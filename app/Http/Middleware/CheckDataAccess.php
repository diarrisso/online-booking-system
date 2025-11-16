<?php

namespace App\Http\Middleware;

use App\Models\AccessLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDataAccess
{
    /**
     * Handle an incoming request and log access to resources.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        // Get the response
        $response = $next($request);

        // Log access if authenticated and accessing specific resources
        if (auth()->check() && $this->shouldLogRequest($request)) {
            $this->logAccess($request, $startTime);
        }

        return $response;
    }

    protected function shouldLogRequest(Request $request): bool
    {
        // Log access to patient data routes
        $logRoutes = [
            'patients',
            'medical-records',
            'prescriptions',
            'invoices',
            'certificates',
            'documents',
            'appointments',
            'lab-tests',
            'vaccinations',
        ];

        foreach ($logRoutes as $route) {
            if (str_contains($request->path(), $route)) {
                return true;
            }
        }

        return false;
    }

    protected function logAccess(Request $request, float $startTime): void
    {
        $duration = (int) ((microtime(true) - $startTime) * 1000);

        $action = match ($request->method()) {
            'GET' => str_contains($request->path(), 'export') ? 'export' : 'view',
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => 'view',
        };

        // Extract resource info from route parameters
        $resourceId = $request->route('patient')
            ?? $request->route('medical_record')
            ?? $request->route('prescription')
            ?? $request->route('invoice')
            ?? null;

        if ($resourceId) {
            AccessLog::create([
                'user_id' => auth()->id(),
                'user_role' => auth()->user()->roles->first()?->name ?? 'unknown',
                'patient_id' => $this->extractPatientId($request),
                'resource_type' => $this->extractResourceType($request),
                'resource_id' => is_object($resourceId) ? $resourceId->id : $resourceId,
                'action' => $action,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'device_type' => $this->getDeviceType($request->userAgent()),
                'browser' => $this->getBrowser($request->userAgent()),
                'platform' => $this->getPlatform($request->userAgent()),
                'session_id' => session()->getId(),
                'accessed_at' => now(),
                'duration_seconds' => $duration,
                'is_legitimate_access' => true,
            ]);
        }
    }

    protected function extractPatientId(Request $request): ?int
    {
        $patient = $request->route('patient');
        if ($patient) {
            return is_object($patient) ? $patient->id : $patient;
        }

        // Try to extract from other resources
        $resource = $request->route('medical_record')
            ?? $request->route('prescription')
            ?? $request->route('invoice');

        if ($resource && is_object($resource)) {
            return $resource->patient_id ?? null;
        }

        return null;
    }

    protected function extractResourceType(Request $request): string
    {
        $path = $request->path();

        if (str_contains($path, 'medical-records')) {
            return 'App\Models\MedicalRecord';
        }
        if (str_contains($path, 'prescriptions')) {
            return 'App\Models\Prescription';
        }
        if (str_contains($path, 'invoices')) {
            return 'App\Models\Invoice';
        }
        if (str_contains($path, 'certificates')) {
            return 'App\Models\MedicalCertificate';
        }
        if (str_contains($path, 'patients')) {
            return 'App\Models\Patient';
        }

        return 'Unknown';
    }

    protected function getDeviceType(?string $userAgent): ?string
    {
        if (! $userAgent) {
            return null;
        }

        if (preg_match('/mobile/i', $userAgent)) {
            return 'mobile';
        }
        if (preg_match('/tablet|ipad/i', $userAgent)) {
            return 'tablet';
        }

        return 'desktop';
    }

    protected function getBrowser(?string $userAgent): ?string
    {
        if (! $userAgent) {
            return null;
        }

        if (preg_match('/Firefox/i', $userAgent)) {
            return 'Firefox';
        }
        if (preg_match('/Chrome/i', $userAgent)) {
            return 'Chrome';
        }
        if (preg_match('/Safari/i', $userAgent)) {
            return 'Safari';
        }
        if (preg_match('/Edge/i', $userAgent)) {
            return 'Edge';
        }

        return 'Unknown';
    }

    protected function getPlatform(?string $userAgent): ?string
    {
        if (! $userAgent) {
            return null;
        }

        if (preg_match('/Windows/i', $userAgent)) {
            return 'Windows';
        }
        if (preg_match('/Mac OS X/i', $userAgent)) {
            return 'macOS';
        }
        if (preg_match('/Linux/i', $userAgent)) {
            return 'Linux';
        }
        if (preg_match('/Android/i', $userAgent)) {
            return 'Android';
        }
        if (preg_match('/iOS|iPhone|iPad/i', $userAgent)) {
            return 'iOS';
        }

        return 'Unknown';
    }
}
