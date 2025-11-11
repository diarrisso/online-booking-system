<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * @OA\Post(
     *     path="/auth/register",
     *     summary="Inscription d'un nouveau patient",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"name", "email", "password", "password_confirmation", "phone"},
     *
     *             @OA\Property(property="name", type="string", example="Jean Dupont"),
     *             @OA\Property(property="email", type="string", format="email", example="jean.dupont@example.com"),
     *             @OA\Property(property="password", type="string", format="password", minLength=8, example="Password123!"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", example="Password123!"),
     *             @OA\Property(property="phone", type="string", example="+33612345678"),
     *             @OA\Property(property="date_of_birth", type="string", format="date", example="1990-01-15"),
     *             @OA\Property(property="gender", type="string", enum={"male", "female", "other"}, example="male"),
     *             @OA\Property(property="address", type="string", example="10 rue de la Paix, 75001 Paris")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Inscription réussie",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Inscription réussie"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="user", ref="#/components/schemas/User"),
     *                 @OA\Property(property="patient", ref="#/components/schemas/Patient"),
     *                 @OA\Property(property="token", type="string", example="1|abc123def456...")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Erreur de validation",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $user->assignRole('patient');

            // Split name into first_name and last_name
            $nameParts = explode(' ', $validated['name'], 2);
            $firstName = $nameParts[0];
            $lastName = $nameParts[1] ?? '';

            $patientData = [
                'user_id' => $user->id,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'phone' => $validated['phone'],
            ];

            // Add optional fields only if provided
            if (isset($validated['date_of_birth'])) {
                $patientData['date_of_birth'] = $validated['date_of_birth'];
            }
            if (isset($validated['gender'])) {
                $patientData['gender'] = $validated['gender'];
            }
            if (isset($validated['address'])) {
                $patientData['address'] = $validated['address'];
            }

            $patient = Patient::create($patientData);

            DB::commit();

            $token = $user->createToken('mobile-app')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => __('mobile.auth.register_success'),
                'data' => [
                    'user' => $user,
                    'patient' => $patient,
                    'token' => $token,
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => __('mobile.auth.register_error'),
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'nullable|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('mobile.auth.invalid_credentials')],
            ]);
        }

        if (! $user->hasRole('patient')) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.auth.access_denied_patient_only'),
            ], 403);
        }

        $deviceName = $request->device_name ?? 'mobile-app';
        $token = $user->createToken($deviceName)->plainTextToken;

        $patient = $user->patient;

        return response()->json([
            'success' => true,
            'message' => __('mobile.auth.login_success'),
            'data' => [
                'user' => $user,
                'patient' => $patient,
                'token' => $token,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => __('mobile.auth.logout_success'),
        ]);
    }

    public function me(Request $request)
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

    public function refreshToken(Request $request)
    {
        $request->validate([
            'device_name' => 'nullable|string',
        ]);

        $request->user()->currentAccessToken()->delete();

        $deviceName = $request->device_name ?? 'mobile-app';
        $token = $request->user()->createToken($deviceName)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => __('mobile.auth.token_refreshed'),
            'data' => [
                'token' => $token,
            ],
        ]);
    }
}
