<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * @OA\Get(
     *     path="/profile",
     *     summary="Récupérer le profil du patient",
     *     tags={"Profile"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Profil récupéré avec succès",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="user", ref="#/components/schemas/User"),
     *                 @OA\Property(property="patient", ref="#/components/schemas/Patient")
     *             )
     *         )
     *     )
     * )
     */
    public function show(Request $request)
    {
        $user = $request->user();
        $patient = $user->patient;

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'patient' => $patient,
            ],
        ]);
    }

    /**
     * @OA\Put(
     *     path="/profile",
     *     summary="Mettre à jour le profil du patient",
     *     tags={"Profile"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\RequestBody(
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="name", type="string", example="Jean Dupont"),
     *             @OA\Property(property="email", type="string", format="email", example="jean.dupont@example.com"),
     *             @OA\Property(property="phone", type="string", example="+33612345678"),
     *             @OA\Property(property="date_of_birth", type="string", format="date", example="1990-01-15"),
     *             @OA\Property(property="gender", type="string", enum={"male", "female", "other"}),
     *             @OA\Property(property="address", type="string"),
     *             @OA\Property(property="blood_type", type="string", example="A+"),
     *             @OA\Property(property="allergies", type="string", example="Pénicilline")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Profil mis à jour avec succès",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Profil mis à jour avec succès"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="user", ref="#/components/schemas/User"),
     *                 @OA\Property(property="patient", ref="#/components/schemas/Patient")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(response=422, description="Erreur de validation")
     * )
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $patient = $user->patient;

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => [
                'sometimes',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => 'sometimes|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:255',
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
        ]);

        if (isset($validated['name']) || isset($validated['email'])) {
            $user->update([
                'name' => $validated['name'] ?? $user->name,
                'email' => $validated['email'] ?? $user->email,
            ]);
        }

        $patientData = array_filter([
            'phone' => $validated['phone'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'address' => $validated['address'] ?? null,
            'blood_type' => $validated['blood_type'] ?? null,
            'allergies' => $validated['allergies'] ?? null,
        ]);

        if (! empty($patientData)) {
            $patient->update($patientData);
        }

        return response()->json([
            'success' => true,
            'message' => 'Profil mis à jour avec succès',
            'data' => [
                'user' => $user->fresh(),
                'patient' => $patient->fresh(),
            ],
        ]);
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (! Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Le mot de passe actuel est incorrect',
            ], 422);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Revoke all tokens except current
        $currentTokenId = $request->user()->currentAccessToken()->id;
        $user->tokens()->where('id', '!=', $currentTokenId)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mot de passe modifié avec succès',
        ]);
    }

    public function medicalHistory(Request $request)
    {
        $patient = $request->user()->patient;

        $history = [
            'appointments_count' => $patient->appointments()->count(),
            'prescriptions_count' => $patient->prescriptions()->count(),
            'certificates_count' => $patient->medicalCertificates()->count(),
            'allergies' => $patient->allergies,
            'blood_type' => $patient->blood_type,
            'recent_appointments' => $patient->appointments()
                ->with(['doctor.user'])
                ->latest()
                ->limit(5)
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $history,
        ]);
    }

    public function notificationPreferences(Request $request)
    {
        $user = $request->user();

        $preferences = $user->notificationPreferences ?? [
            'email_appointment_reminders' => true,
            'sms_appointment_reminders' => true,
            'email_new_documents' => true,
            'push_notifications' => true,
        ];

        return response()->json([
            'success' => true,
            'data' => $preferences,
        ]);
    }

    public function updateNotificationPreferences(Request $request)
    {
        $validated = $request->validate([
            'email_appointment_reminders' => 'boolean',
            'sms_appointment_reminders' => 'boolean',
            'email_new_documents' => 'boolean',
            'push_notifications' => 'boolean',
        ]);

        $user = $request->user();

        // Update or create notification preferences
        $user->notificationPreferences()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Préférences mises à jour avec succès',
        ]);
    }

    public function deleteAccount(Request $request)
    {
        $validated = $request->validate([
            'password' => 'required',
        ]);

        $user = $request->user();

        if (! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mot de passe incorrect',
            ], 422);
        }

        // Soft delete user and related data
        $user->patient->delete();
        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Compte supprimé avec succès',
        ]);
    }
}
