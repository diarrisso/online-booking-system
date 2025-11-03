<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerApiLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'external_partner_id',
        'partner_api_token_id',
        'endpoint',
        'method',
        'status_code',
        'ip_address',
        'user_agent',
        'request_data',
        'response_data',
        'response_time_ms',
        'error_message',
        'created_at',
    ];

    protected $casts = [
        'status_code' => 'integer',
        'request_data' => 'array',
        'response_data' => 'array',
        'response_time_ms' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * Get the external partner for this log
     */
    public function externalPartner(): BelongsTo
    {
        return $this->belongsTo(ExternalPartner::class);
    }

    /**
     * Get the API token used for this request
     */
    public function apiToken(): BelongsTo
    {
        return $this->belongsTo(PartnerApiToken::class, 'partner_api_token_id');
    }

    /**
     * Scope: Today's logs
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', now());
    }

    /**
     * Scope: Recent logs
     */
    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }

    /**
     * Scope: Successful requests (2xx status codes)
     */
    public function scopeSuccessful($query)
    {
        return $query->whereBetween('status_code', [200, 299]);
    }

    /**
     * Scope: Failed requests (4xx, 5xx status codes)
     */
    public function scopeFailed($query)
    {
        return $query->where('status_code', '>=', 400);
    }

    /**
     * Scope: Client errors (4xx status codes)
     */
    public function scopeClientErrors($query)
    {
        return $query->whereBetween('status_code', [400, 499]);
    }

    /**
     * Scope: Server errors (5xx status codes)
     */
    public function scopeServerErrors($query)
    {
        return $query->whereBetween('status_code', [500, 599]);
    }

    /**
     * Scope: Filter by endpoint
     */
    public function scopeEndpoint($query, string $endpoint)
    {
        return $query->where('endpoint', $endpoint);
    }

    /**
     * Scope: Filter by method
     */
    public function scopeMethod($query, string $method)
    {
        return $query->where('method', strtoupper($method));
    }

    /**
     * Scope: Filter by partner
     */
    public function scopeForPartner($query, int $partnerId)
    {
        return $query->where('external_partner_id', $partnerId);
    }

    /**
     * Scope: Slow requests (response time > threshold)
     */
    public function scopeSlow($query, int $thresholdMs = 1000)
    {
        return $query->where('response_time_ms', '>', $thresholdMs);
    }

    /**
     * Create a new API log entry
     */
    public static function logRequest(
        ExternalPartner $partner,
        ?PartnerApiToken $token,
        string $endpoint,
        string $method,
        int $statusCode,
        string $ipAddress,
        ?string $userAgent,
        ?array $requestData,
        ?array $responseData,
        int $responseTimeMs,
        ?string $errorMessage = null
    ): self {
        return self::create([
            'external_partner_id' => $partner->id,
            'partner_api_token_id' => $token?->id,
            'endpoint' => $endpoint,
            'method' => strtoupper($method),
            'status_code' => $statusCode,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'request_data' => $requestData,
            'response_data' => $responseData,
            'response_time_ms' => $responseTimeMs,
            'error_message' => $errorMessage,
            'created_at' => now(),
        ]);
    }

    /**
     * Check if request was successful
     */
    public function isSuccessful(): bool
    {
        return $this->status_code >= 200 && $this->status_code < 300;
    }

    /**
     * Check if request failed
     */
    public function isFailed(): bool
    {
        return $this->status_code >= 400;
    }

    /**
     * Check if request was slow
     */
    public function isSlow(int $thresholdMs = 1000): bool
    {
        return $this->response_time_ms > $thresholdMs;
    }

    /**
     * Get response time in seconds
     */
    public function getResponseTimeSecondsAttribute(): float
    {
        return round($this->response_time_ms / 1000, 3);
    }

    /**
     * Get status code category
     */
    public function getStatusCategoryAttribute(): string
    {
        return match (true) {
            $this->status_code >= 200 && $this->status_code < 300 => 'success',
            $this->status_code >= 300 && $this->status_code < 400 => 'redirect',
            $this->status_code >= 400 && $this->status_code < 500 => 'client_error',
            $this->status_code >= 500 => 'server_error',
            default => 'unknown'
        };
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status_category) {
            'success' => 'success',
            'redirect' => 'info',
            'client_error' => 'warning',
            'server_error' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Get sanitized request data (remove sensitive info)
     */
    public function getSanitizedRequestDataAttribute(): ?array
    {
        if (! $this->request_data) {
            return null;
        }

        $sanitized = $this->request_data;

        // Remove sensitive fields
        $sensitiveFields = ['password', 'token', 'api_key', 'secret'];

        foreach ($sensitiveFields as $field) {
            if (isset($sanitized[$field])) {
                $sanitized[$field] = '***REDACTED***';
            }
        }

        return $sanitized;
    }

    /**
     * Get formatted endpoint with method
     */
    public function getFormattedEndpointAttribute(): string
    {
        return "{$this->method} {$this->endpoint}";
    }

    /**
     * Get time ago in human-readable format
     */
    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }
}
