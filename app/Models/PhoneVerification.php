<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhoneVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone_number',
        'code',
        'purpose',
        'verified',
        'expires_at',
        'ip_address',
        'user_agent',
        'attempts',
    ];

    protected $casts = [
        'verified' => 'boolean',
        'expires_at' => 'datetime',
        'attempts' => 'integer',
    ];

    /**
     * Générer un nouveau code OTP
     */
    public static function generateCode(): string
    {
        return str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Créer ou mettre à jour un code de vérification
     */
    public static function createOrUpdate(
        string $phoneNumber,
        string $purpose = 'login',
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): self {
        // Supprimer les anciens codes non vérifiés pour ce numéro
        self::where('phone_number', $phoneNumber)
            ->where('verified', false)
            ->delete();

        // Créer un nouveau code
        return self::create([
            'phone_number' => $phoneNumber,
            'code' => self::generateCode(),
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(5), // 5 minutes de validité
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }

    /**
     * Vérifier si le code est valide
     */
    public function isValid(): bool
    {
        return ! $this->verified
            && $this->expires_at->isFuture()
            && $this->attempts < 5; // Maximum 5 tentatives
    }

    /**
     * Vérifier le code
     */
    public function verify(string $code): bool
    {
        $this->increment('attempts');

        if (! $this->isValid()) {
            return false;
        }

        if ($this->code === $code) {
            $this->update(['verified' => true]);

            return true;
        }

        return false;
    }

    /**
     * Scope : Codes valides (non expirés, non vérifiés)
     */
    public function scopeValid($query)
    {
        return $query->where('verified', false)
            ->where('expires_at', '>', now())
            ->where('attempts', '<', 5);
    }

    /**
     * Scope : Codes pour un numéro de téléphone
     */
    public function scopeForPhone($query, string $phoneNumber)
    {
        return $query->where('phone_number', $phoneNumber);
    }

    /**
     * Scope : Codes par objectif
     */
    public function scopeForPurpose($query, string $purpose)
    {
        return $query->where('purpose', $purpose);
    }

    /**
     * Nettoyer les anciens codes expirés (appelé par un scheduler)
     */
    public static function cleanupExpired(): int
    {
        return self::where('expires_at', '<', now()->subHours(24))
            ->delete();
    }
}
