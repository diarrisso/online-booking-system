<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProfileController extends Controller
{
    /**
     * Show the doctor's profile page
     */
    public function show(Request $request)
    {
        $user = $request->user();
        $doctor = Doctor::with(['user', 'specialization'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        $specializations = Specialization::orderBy('name')->get();

        return Inertia::render('Doctor/Profile', [
            'doctor' => $doctor,
            'specializations' => $specializations,
        ]);
    }

    /**
     * Update doctor's professional information
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $doctor = Doctor::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'license_number' => 'nullable|string|max:255',
            'specialization_id' => 'nullable|exists:specializations,id',
            'years_of_experience' => 'nullable|integer|min:0|max:100',
            'education' => 'nullable|string|max:1000',
            'languages' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'consultation_fee' => 'nullable|numeric|min:0|max:999999.99',
        ]);

        $doctor->update($validated);

        return redirect()
            ->route('doctor.profile.show')
            ->with('success', 'Profil professionnel mis à jour avec succès');
    }

    /**
     * Update doctor's user information
     */
    public function updateUser(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return redirect()
            ->route('doctor.profile.show')
            ->with('success', 'Informations personnelles mises à jour');
    }

    /**
     * Upload profile photo
     */
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|max:2048', // 2MB max
        ]);

        $user = $request->user();

        // Delete old photo if exists
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        // Store new photo
        $path = $request->file('photo')->store('profile-photos', 'public');

        $user->update([
            'profile_photo_path' => $path,
        ]);

        return redirect()
            ->route('doctor.profile.show')
            ->with('success', 'Photo de profil mise à jour');
    }

    /**
     * Delete profile photo
     */
    public function deletePhoto(Request $request)
    {
        $user = $request->user();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);

            $user->update([
                'profile_photo_path' => null,
            ]);
        }

        return redirect()
            ->route('doctor.profile.show')
            ->with('success', 'Photo de profil supprimée');
    }
}
