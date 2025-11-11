<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PhoneVerification;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class PhoneAuthController extends Controller
{
    public function __construct(
        private readonly SmsService $smsService
    ) {}

    /**
     * Send OTP code to phone number
     */
    public function sendCode(Request $request): JsonResponse
    {
        $request->validate([
            'phone_number' => ['required', 'string'],
            'country_code' => ['required', 'string'],
            'purpose' => ['required', 'in:login,register'],
        ]);

        // Format phone number
        $phoneNumber = SmsService::formatPhoneNumber(
            $request->phone_number,
            ltrim($request->country_code, '+')
        );

        // Validate format
        if (! SmsService::validatePhoneNumber($phoneNumber)) {
            throw ValidationException::withMessages([
                'phone_number' => ['Le format du numéro de téléphone est invalide.'],
            ]);
        }

        // Rate limiting: 3 attempts per 10 minutes
        $key = 'send-otp:'.$phoneNumber;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'phone_number' => ["Trop de tentatives. Réessayez dans {$seconds} secondes."],
            ]);
        }

        RateLimiter::hit($key, 600); // 10 minutes

        // Check if user exists for login purpose
        if ($request->purpose === 'login') {
            $user = User::where('phone', $phoneNumber)->first();

            if (! $user) {
                throw ValidationException::withMessages([
                    'phone_number' => ['Aucun compte n\'existe avec ce numéro de téléphone.'],
                ]);
            }
        }

        // Check if user already exists for register purpose
        if ($request->purpose === 'register') {
            $existingUser = User::where('phone', $phoneNumber)->first();

            if ($existingUser) {
                throw ValidationException::withMessages([
                    'phone_number' => ['Un compte existe déjà avec ce numéro de téléphone.'],
                ]);
            }
        }

        // Create OTP code
        $verification = PhoneVerification::createOrUpdate(
            $phoneNumber,
            $request->purpose,
            $request->ip(),
            $request->userAgent()
        );

        // Send SMS
        $sent = $this->smsService->sendOtp($phoneNumber, $verification->code);

        if (! $sent) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi du SMS. Veuillez réessayer.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Code de vérification envoyé avec succès.',
            'phone_number' => $phoneNumber,
            'expires_in' => 300, // 5 minutes
        ]);
    }

    /**
     * Verify OTP code and login
     */
    public function verifyCode(Request $request): JsonResponse
    {
        $request->validate([
            'phone_number' => ['required', 'string'],
            'code' => ['required', 'string', 'size:6'],
            'purpose' => ['required', 'in:login,register'],
        ]);

        $phoneNumber = $request->phone_number;

        // Rate limiting: 5 attempts per 10 minutes
        $key = 'verify-otp:'.$phoneNumber;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'code' => ["Trop de tentatives. Réessayez dans {$seconds} secondes."],
            ]);
        }

        RateLimiter::hit($key, 600);

        // Find the verification code
        $verification = PhoneVerification::forPhone($phoneNumber)
            ->forPurpose($request->purpose)
            ->valid()
            ->latest()
            ->first();

        if (! $verification) {
            throw ValidationException::withMessages([
                'code' => ['Code de vérification invalide ou expiré.'],
            ]);
        }

        // Verify the code
        if (! $verification->verify($request->code)) {
            throw ValidationException::withMessages([
                'code' => ['Le code de vérification est incorrect.'],
            ]);
        }

        // Clear rate limiter
        RateLimiter::clear($key);

        // Handle login
        if ($request->purpose === 'login') {
            return $this->handleLogin($phoneNumber, $request);
        }

        // Handle registration (return success, frontend will show registration form)
        if ($request->purpose === 'register') {
            return response()->json([
                'success' => true,
                'verified' => true,
                'message' => 'Numéro vérifié avec succès. Complétez votre inscription.',
                'phone_number' => $phoneNumber,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Action non reconnue.',
        ], 400);
    }

    /**
     * Complete registration after phone verification
     */
    public function completeRegistration(Request $request): JsonResponse
    {
        $request->validate([
            'phone_number' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Verify that phone was verified
        $verification = PhoneVerification::forPhone($request->phone_number)
            ->where('verified', true)
            ->where('created_at', '>', now()->subMinutes(30)) // Valid for 30 minutes
            ->latest()
            ->first();

        if (! $verification) {
            throw ValidationException::withMessages([
                'phone_number' => ['Vérification expirée. Veuillez recommencer.'],
            ]);
        }

        // Check if user already exists
        $existingUser = User::where('phone', $request->phone_number)->first();
        if ($existingUser) {
            throw ValidationException::withMessages([
                'phone_number' => ['Ce numéro est déjà utilisé.'],
            ]);
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone_number,
            'password' => Hash::make($request->password),
        ]);

        // Assign default patient role
        $patientRole = \App\Models\Role::where('name', 'patient')->first();
        if ($patientRole) {
            $user->roles()->attach($patientRole->id);
        }

        // Create patient record
        \App\Models\Patient::create([
            'user_id' => $user->id,
        ]);

        // Login the user
        Auth::login($user);

        // Generate token for mobile
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Inscription réussie!',
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Handle login after successful verification
     */
    private function handleLogin(string $phoneNumber, Request $request): JsonResponse
    {
        $user = User::where('phone', $phoneNumber)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'phone_number' => ['Utilisateur introuvable.'],
            ]);
        }

        // Login the user
        Auth::login($user);

        // Generate token for mobile/API
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie!',
            'user' => $user->load('roles', 'permissions'),
            'token' => $token,
            'two_factor' => false, // Phone auth is already 2FA
        ]);
    }

    /**
     * Get supported countries list
     */
    public function getCountries(): JsonResponse
    {
        return response()->json([
            'countries' => SmsService::getSupportedCountries(),
        ]);
    }

    /**
     * Check if phone number is registered
     */
    public function checkPhone(Request $request): JsonResponse
    {
        $request->validate([
            'phone_number' => ['required', 'string'],
            'country_code' => ['required', 'string'],
        ]);

        $phoneNumber = SmsService::formatPhoneNumber(
            $request->phone_number,
            ltrim($request->country_code, '+')
        );

        $exists = User::where('phone', $phoneNumber)->exists();

        return response()->json([
            'exists' => $exists,
            'phone_number' => $phoneNumber,
        ]);
    }
}
