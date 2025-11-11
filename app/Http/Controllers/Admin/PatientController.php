<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\QueryFilters\SearchFilter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PatientController extends Controller
{
    /**
     * Display a listing of patients with advanced filtering
     */
    public function index(Request $request): Response
    {
        $patients = QueryBuilder::for(Patient::class)
            ->with(['user', 'primaryDoctor.user'])
            ->allowedFilters([
                // Multi-column search using custom filter
                AllowedFilter::custom('search', new SearchFilter([
                    'first_name',
                    'last_name',
                    'phone',
                    'national_id',
                    'email',
                    'user.email',
                ])),

                // Exact filters
                AllowedFilter::exact('gender'),
                AllowedFilter::exact('blood_type'),
                AllowedFilter::exact('primary_doctor_id'),

                // Partial filters (LIKE queries)
                AllowedFilter::partial('city'),
                AllowedFilter::partial('postal_code'),

                // Model scopes
                AllowedFilter::scope('active'),
                AllowedFilter::scope('has_insurance', 'hasInsurance'),
                AllowedFilter::scope('recently_created', 'recentlyCreated'),
                AllowedFilter::scope('without_primary_doctor', 'withoutPrimaryDoctor'),
                AllowedFilter::scope('with_upcoming_appointments', 'withUpcomingAppointments'),
            ])
            ->allowedSorts([
                'created_at',
                'first_name',
                'last_name',
                'date_of_birth',
                'email',
            ])
            ->defaultSort('-created_at')
            ->paginate($request->get('per_page', 15))
            ->withQueryString();

        // Get all doctors for the dropdown
        $doctors = \App\Models\Doctor::with('user')
            ->get()
            ->map(fn ($doctor) => [
                'id' => $doctor->id,
                'name' => $doctor->user->name ?? 'N/A',
                'specialization' => $doctor->specialization->name ?? 'N/A',
            ]);

        return Inertia::render('Admin/Patients/Index', [
            'patients' => $patients,
            'doctors' => $doctors,
            'filters' => $request->only([
                'search',
                'gender',
                'blood_type',
                'primary_doctor_id',
                'city',
                'sort',
                'per_page',
            ]),
        ]);
    }

    /**
     * Store a newly created patient
     */
    public function store(StorePatientRequest $request): JsonResponse
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            // Create user
            $user = User::create([
                'name' => $validated['first_name'].' '.$validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);

            // Assign patient role
            $patientRole = Role::where('name', Role::PATIENT)->first();
            if ($patientRole) {
                $user->assignRole($patientRole);
            }

            // Create patient
            $patient = Patient::create([
                'user_id' => $user->id,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'phone' => $validated['phone'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'national_id' => $validated['national_id'] ?? null,
                'blood_type' => $validated['blood_type'] ?? null,
                'address' => $validated['address'] ?? null,
                'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
                'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
                'allergies' => $validated['allergies'] ?? null,
                'chronic_diseases' => $validated['chronic_diseases'] ?? null,
                'primary_doctor_id' => $validated['primary_doctor_id'] ?? null,
            ]);

            DB::commit();

            Log::info('Patient created', [
                'patient_id' => $patient->id,
                'user_id' => $user->id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Patient créé avec succès',
                'patient' => $patient->load('user'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create patient', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du patient: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified patient
     */
    public function show(int $id): Response
    {
        $patient = Patient::with(['user', 'appointments.doctor', 'documents'])
            ->findOrFail($id);

        return Inertia::render('Admin/Patients/Show', [
            'patient' => $patient,
        ]);
    }

    /**
     * Update the specified patient
     */
    public function update(UpdatePatientRequest $request, int $id): JsonResponse
    {
        $patient = Patient::with('user')->findOrFail($id);

        $validated = $request->validated();

        DB::beginTransaction();

        try {
            // Update user if needed
            if (isset($validated['email']) || isset($validated['password'])) {
                $userData = [];

                if (isset($validated['email'])) {
                    $userData['email'] = $validated['email'];
                }

                if (isset($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }

                if (isset($validated['first_name']) || isset($validated['last_name'])) {
                    $userData['name'] = ($validated['first_name'] ?? $patient->first_name).' '.
                                       ($validated['last_name'] ?? $patient->last_name);
                }

                $patient->user->update($userData);
            }

            // Update patient
            $patient->update(array_filter($validated, function ($key) {
                return ! in_array($key, ['email', 'password']);
            }, ARRAY_FILTER_USE_KEY));

            DB::commit();

            Log::info('Patient updated', [
                'patient_id' => $patient->id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Patient modifié avec succès',
                'patient' => $patient->fresh('user'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update patient', [
                'patient_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification',
            ], 500);
        }
    }

    /**
     * Remove the specified patient
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $patient = Patient::findOrFail($id);

            // Check if patient has upcoming appointments
            $hasUpcomingAppointments = $patient->appointments()
                ->where('appointment_date', '>=', now())
                ->exists();

            if ($hasUpcomingAppointments) {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de supprimer ce patient car il a des rendez-vous à venir.',
                ], 422);
            }

            DB::beginTransaction();

            $userId = $patient->user_id;
            $patient->delete();

            // Delete associated user
            User::find($userId)?->delete();

            DB::commit();

            Log::info('Patient deleted', [
                'patient_id' => $id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Patient supprimé avec succès',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete patient', [
                'patient_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression',
            ], 500);
        }
    }
}
