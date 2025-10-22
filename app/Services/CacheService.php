<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    // Cache TTL en secondes
    const DASHBOARD_STATS_TTL = 300; // 5 minutes

    const PATIENT_LIST_TTL = 600; // 10 minutes

    const DOCTOR_LIST_TTL = 600; // 10 minutes

    const APPOINTMENT_STATS_TTL = 300; // 5 minutes

    const INVENTORY_ALERTS_TTL = 600; // 10 minutes

    const USER_PERMISSIONS_TTL = 3600; // 1 heure

    /**
     * Get dashboard statistics with caching
     */
    public function getDashboardStats(string $period = 'today'): array
    {
        $cacheKey = "dashboard_stats_{$period}_".now()->format('Y-m-d-H');

        return Cache::remember($cacheKey, self::DASHBOARD_STATS_TTL, function () {
            // Logique pour récupérer les stats (à implémenter selon besoin)
            return [];
        });
    }

    /**
     * Get user permissions with caching
     */
    public function getUserPermissions(int $userId): array
    {
        $cacheKey = "user_permissions_{$userId}";

        return Cache::remember($cacheKey, self::USER_PERMISSIONS_TTL, function () use ($userId) {
            $user = \App\Models\User::with('roles.permissions')->find($userId);

            return $user ? $user->getAllPermissions()->pluck('name')->toArray() : [];
        });
    }

    /**
     * Get appointments for today with caching
     */
    public function getTodayAppointments(?int $doctorId = null): array
    {
        $cacheKey = $doctorId
            ? "appointments_today_doctor_{$doctorId}"
            : 'appointments_today_all';

        return Cache::remember($cacheKey, self::APPOINTMENT_STATS_TTL, function () use ($doctorId) {
            $query = \App\Models\Appointment::whereDate('appointment_date', today())
                ->with(['patient.user', 'doctor.user', 'timeSlot']);

            if ($doctorId) {
                $query->where('doctor_id', $doctorId);
            }

            return $query->get()->toArray();
        });
    }

    /**
     * Get inventory alerts with caching
     */
    public function getInventoryAlerts(): array
    {
        $cacheKey = 'inventory_alerts';

        return Cache::remember($cacheKey, self::INVENTORY_ALERTS_TTL, function () {
            return \App\Models\MedicalInventoryItem::where('quantity', '<=', \DB::raw('minimum_stock'))
                ->orWhere('expiry_date', '<=', now()->addMonths(3))
                ->with('supplier')
                ->get()
                ->toArray();
        });
    }

    /**
     * Clear specific cache keys
     */
    public function clearDashboardCache(): void
    {
        Cache::tags(['dashboard'])->flush();
    }

    public function clearUserPermissions(int $userId): void
    {
        Cache::forget("user_permissions_{$userId}");
    }

    public function clearAppointmentsCache(?int $doctorId = null): void
    {
        if ($doctorId) {
            Cache::forget("appointments_today_doctor_{$doctorId}");
        } else {
            Cache::forget('appointments_today_all');
        }
    }

    public function clearInventoryCache(): void
    {
        Cache::forget('inventory_alerts');
    }

    /**
     * Clear all application cache
     */
    public function clearAllCache(): void
    {
        Cache::flush();
    }

    /**
     * Warm up cache with frequently accessed data
     */
    public function warmUpCache(): void
    {
        // Pre-load dashboard stats
        $this->getDashboardStats('today');

        // Pre-load today's appointments
        $this->getTodayAppointments();

        // Pre-load inventory alerts
        $this->getInventoryAlerts();
    }
}
