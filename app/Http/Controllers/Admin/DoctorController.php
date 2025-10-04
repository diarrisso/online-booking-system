<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class DoctorController extends Controller
{
    /**
     * Display a listing of doctors
     */
    public function index(Request $request): Response
    {
        $query = Doctor::with(['user', 'specialization']);

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by specialization
        if ($request->has('specialization_id') && $request->specialization_id) {
            $query->where('specialization_id', $request->specialization_id);
        }

        // Filter by status
        if ($request->has('is_active')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('is_active', $request->is_active);
            });
        }

        $doctors = $query->orderBy('created_at', 'desc')->paginate(15);

        $specializations = \App\Models\Specialization::all();

        return Inertia::render('Admin/Doctors/Index', [
            'doctors' => $doctors,
            'specializations' => $specializations,
            'filters' => $request->only(['search', 'specialization_id', 'is_active'])
        ]);
    }

    /**
     * Store a newly created doctor
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'specialization_id' => 'required|exists:specializations,id',
            'license_number' => 'nullable|string|max:50',
            'bio' => 'nullable|string',
            'consultation_fee' => 'nullable|numeric|min:0',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // Create user
            $user = User::create([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);

            // Assign doctor role
            $doctorRole = Role::where('name', Role::DOCTOR)->first();
            if ($doctorRole) {
                $user->assignRole($doctorRole);
            }

            // Handle photo upload
            $photoPath = null;
            if ($request->hasFile('profile_photo')) {
                $photoPath = $request->file('profile_photo')->store('doctors', 'public');
            }

            // Create doctor
            $doctor = Doctor::create([
                'user_id' => $user->id,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'phone' => $validated['phone'],
                'specialization_id' => $validated['specialization_id'],
                'license_number' => $validated['license_number'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'consultation_fee' => $validated['consultation_fee'] ?? null,
                'profile_photo_path' => $photoPath,
            ]);

            DB::commit();

            Log::info('Doctor created', [
                'doctor_id' => $doctor->id,
                'user_id' => $user->id,
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Médecin créé avec succès',
                'doctor' => $doctor->load(['user', 'specialization'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create doctor', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du médecin: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified doctor
     */
    public function show(int $id): Response
    {
        $doctor = Doctor::with(['user', 'specialization', 'timeSlots', 'appointments'])
            ->findOrFail($id);

        return Inertia::render('Admin/Doctors/Show', [
            'doctor' => $doctor
        ]);
    }

    /**
     * Update the specified doctor
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $doctor = Doctor::with('user')->findOrFail($id);

        $validated = $request->validate([
            'email' => 'sometimes|email|unique:users,email,' . $doctor->user_id,
            'password' => 'nullable|min:8',
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'specialization_id' => 'sometimes|exists:specializations,id',
            'license_number' => 'nullable|string|max:50',
            'bio' => 'nullable|string',
            'consultation_fee' => 'nullable|numeric|min:0',
            'profile_photo' => 'nullable|image|max:2048',
            'is_active' => 'sometimes|boolean',
        ]);

        DB::beginTransaction();

        try {
            // Update user if needed
            if (isset($validated['email']) || isset($validated['password']) || isset($validated['is_active'])) {
                $userData = [];

                if (isset($validated['email'])) {
                    $userData['email'] = $validated['email'];
                }

                if (isset($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }

                if (isset($validated['is_active'])) {
                    $userData['is_active'] = $validated['is_active'];
                }

                if (isset($validated['first_name']) || isset($validated['last_name'])) {
                    $userData['name'] = ($validated['first_name'] ?? $doctor->first_name) . ' ' .
                                       ($validated['last_name'] ?? $doctor->last_name);
                }

                $doctor->user->update($userData);
            }

            // Handle photo upload
            if ($request->hasFile('profile_photo')) {
                // Delete old photo
                if ($doctor->profile_photo_path) {
                    Storage::disk('public')->delete($doctor->profile_photo_path);
                }
                $validated['profile_photo_path'] = $request->file('profile_photo')->store('doctors', 'public');
                unset($validated['profile_photo']);
            }

            // Update doctor
            $doctor->update(array_filter($validated, function ($key) {
                return !in_array($key, ['email', 'password', 'is_active', 'profile_photo']);
            }, ARRAY_FILTER_USE_KEY));

            DB::commit();

            Log::info('Doctor updated', [
                'doctor_id' => $doctor->id,
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Médecin modifié avec succès',
                'doctor' => $doctor->fresh(['user', 'specialization'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update doctor', [
                'doctor_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification'
            ], 500);
        }
    }

    /**
     * Remove the specified doctor
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $doctor = Doctor::findOrFail($id);

            // Check if doctor has upcoming appointments
            $hasUpcomingAppointments = $doctor->appointments()
                ->where('appointment_date', '>=', now())
                ->exists();

            if ($hasUpcomingAppointments) {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de supprimer ce médecin car il a des rendez-vous à venir.'
                ], 422);
            }

            DB::beginTransaction();

            // Delete photo
            if ($doctor->profile_photo_path) {
                Storage::disk('public')->delete($doctor->profile_photo_path);
            }

            $userId = $doctor->user_id;
            $doctor->delete();

            // Delete associated user
            User::find($userId)?->delete();

            DB::commit();

            Log::info('Doctor deleted', [
                'doctor_id' => $id,
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Médecin supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete doctor', [
                'doctor_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression'
            ], 500);
        }
    }
}
