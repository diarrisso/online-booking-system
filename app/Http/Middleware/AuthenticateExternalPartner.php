<?php

namespace App\Http\Middleware;

use App\Models\PartnerApiLog;
use App\Models\PartnerApiToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateExternalPartner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $scope = null): Response
    {
        // Get token from header
        $token = $request->bearerToken();

        if (! $token) {
            return $this->unauthorizedResponse('Missing API token');
        }

        // Find token in database
        $apiToken = PartnerApiToken::where('token', hash('sha256', $token))->first();

        if (! $apiToken) {
            return $this->unauthorizedResponse('Invalid API token');
        }

        // Check if token is valid
        if (! $apiToken->isValid()) {
            return $this->unauthorizedResponse('Token is inactive or expired');
        }

        // Check IP whitelist
        if (! $apiToken->isIpAllowed($request->ip())) {
            $this->logApiAccess($apiToken, $request, 'forbidden', 'IP not whitelisted');

            return $this->forbiddenResponse('IP address not allowed');
        }

        // Check scope if specified
        if ($scope && ! $apiToken->hasScope($scope)) {
            $this->logApiAccess($apiToken, $request, 'forbidden', "Missing scope: {$scope}");

            return $this->forbiddenResponse('Insufficient permissions');
        }

        // Check if partner is active
        $partner = $apiToken->externalPartner;
        if (! $partner || $partner->status !== 'active') {
            $this->logApiAccess($apiToken, $request, 'forbidden', 'Partner inactive');

            return $this->forbiddenResponse('Partner account is inactive');
        }

        // Mark token as used
        $apiToken->markAsUsed();

        // Store authenticated partner in request
        $request->merge(['external_partner' => $partner]);
        $request->merge(['api_token' => $apiToken]);

        // Log successful access
        $this->logApiAccess($apiToken, $request, 'success');

        return $next($request);
    }

    /**
     * Log API access
     */
    private function logApiAccess(PartnerApiToken $apiToken, Request $request, string $status, ?string $errorMessage = null): void
    {
        PartnerApiLog::create([
            'partner_api_token_id' => $apiToken->id,
            'external_partner_id' => $apiToken->external_partner_id,
            'endpoint' => $request->path(),
            'http_method' => $request->method(),
            'request_payload' => $request->except(['password', 'token']),
            'response_status' => $status === 'success' ? 200 : ($status === 'forbidden' ? 403 : 401),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'error_message' => $errorMessage,
            'executed_at' => now(),
        ]);
    }

    /**
     * Return unauthorized response
     */
    private function unauthorizedResponse(string $message): Response
    {
        return response()->json([
            'error' => 'Unauthorized',
            'message' => $message,
        ], 401);
    }

    /**
     * Return forbidden response
     */
    private function forbiddenResponse(string $message): Response
    {
        return response()->json([
            'error' => 'Forbidden',
            'message' => $message,
        ], 403);
    }
}
