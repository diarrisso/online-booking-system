<?php

namespace App\Services;

use App\Models\MedicalInventoryItem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Service de cache pour statistiques agrégées (Conformité RGPD)
 *
 * Ce service cache UNIQUEMENT des données agrégées et anonymisées:
 * - Compteurs (nombres de patients, rendez-vous)
 * - Sommes (revenus totaux)
 * - Moyennes (temps d'attente moyen)
 *
 * ❌ JAMAIS de données personnelles identifiables
 * ✅ Seulement des statistiques agrégées sans identité
 */
class AggregateStatsCacheService
{
    private const CACHE_TTL_HOURLY = 3600; // 1 heure

    private const CACHE_TTL_DAILY = 86400; // 24 heures

    private const CACHE_TTL_FOREVER = 0; // Permanent (pour données statiques)

    /**
     * Obtenir les statistiques du tableau de bord admin (cachées)
     * Données 100% agrégées et anonymisées - Conformité RGPD ✅
     */
    public function getDashboardStats(): array
    {
        $cacheKey = 'dashboard_aggregate_stats_'.now()->format('Y-m-d-H');

        return Cache::remember($cacheKey, self::CACHE_TTL_HOURLY, function () {
            return [
                'patients' => $this->getPatientStats(),
                'appointments' => $this->getAppointmentStats(),
                'revenue' => $this->getRevenueStats(),
                'doctors' => $this->getDoctorStats(),
                'inventory' => $this->getInventoryAlerts(),
            ];
        });
    }

    /**
     * Obtenir statistiques salle d'attente (cachées 5 minutes)
     * Données agrégées sans identité - Conformité RGPD ✅
     */
    public function getWaitingRoomStats(?string $date = null): object
    {
        $date = $date ?? now()->toDateString();
        $cacheKey = "waiting_room_stats_{$date}_".now()->format('Hi');

        return Cache::remember($cacheKey, 300, function () use ($date) { // 5 minutes
            return DB::table('waiting_rooms')
                ->join('appointments', 'waiting_rooms.appointment_id', '=', 'appointments.id')
                ->whereDate('appointments.appointment_date', $date)
                ->selectRaw("
                    COUNT(CASE WHEN waiting_rooms.status IN ('checked_in', 'waiting') THEN 1 END) as waiting,
                    COUNT(CASE WHEN waiting_rooms.status = 'in_consultation' THEN 1 END) as in_consultation,
                    COUNT(CASE WHEN waiting_rooms.status = 'completed' THEN 1 END) as completed,
                    COUNT(*) as total,
                    COUNT(CASE WHEN waiting_rooms.priority = 'urgent' AND waiting_rooms.status IN ('checked_in', 'waiting') THEN 1 END) as urgent,
                    COUNT(CASE WHEN waiting_rooms.priority = 'high' AND waiting_rooms.status IN ('checked_in', 'waiting') THEN 1 END) as high,
                    AVG(CASE WHEN waiting_rooms.status = 'completed' AND waiting_rooms.wait_time_minutes IS NOT NULL THEN waiting_rooms.wait_time_minutes END) as avg_wait_time
                ")
                ->first();
        });
    }

    /**
     * Obtenir listes de référence (cachées longtemps)
     * Données statiques - Conformité RGPD ✅
     */
    public function getReferenceData(string $type): mixed
    {
        $cacheKey = "reference_data_{$type}";

        return Cache::remember($cacheKey, self::CACHE_TTL_DAILY, function () use ($type) {
            return match ($type) {
                'appointment_types' => DB::table('appointment_types')
                    ->select('id', 'name', 'duration_minutes', 'description')
                    ->where('is_active', true)
                    ->get(),

                'specializations' => DB::table('specializations')
                    ->select('id', 'name', 'description')
                    ->get(),

                'insurances' => DB::table('insurances')
                    ->select('id', 'name', 'coverage_percentage', 'is_active')
                    ->where('is_active', true)
                    ->get(),

                default => null,
            };
        });
    }

    /**
     * Vider le cache des statistiques (à appeler après changements importants)
     */
    public function clearStatsCache(): void
    {
        $patterns = [
            'dashboard_aggregate_stats_*',
            'waiting_room_stats_*',
            'reference_data_*',
        ];

        foreach ($patterns as $pattern) {
            Cache::forget($pattern);
        }
    }

    /**
     * Statistiques patients (agrégées, anonymisées)
     */
    private function getPatientStats(): object
    {
        return DB::table('patients')
            ->selectRaw('
                COUNT(*) as total_patients,
                COUNT(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN 1 END) as new_this_month,
                COUNT(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN 1 END) as new_last_month,
                COUNT(CASE WHEN created_at >= ? THEN 1 END) as new_this_week
            ', [
                now()->month,
                now()->year,
                now()->subMonth()->month,
                now()->subMonth()->year,
                now()->subDays(7),
            ])
            ->first();
    }

    /**
     * Statistiques rendez-vous (agrégées)
     */
    private function getAppointmentStats(): object
    {
        $today = now()->toDateString();
        $startOfWeek = now()->startOfWeek()->toDateString();
        $endOfWeek = now()->endOfWeek()->toDateString();

        return DB::table('appointments')
            ->selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN status = "pending" THEN 1 END) as pending,
                COUNT(CASE WHEN status = "confirmed" THEN 1 END) as confirmed,
                COUNT(CASE WHEN status = "completed" THEN 1 END) as completed,
                COUNT(CASE WHEN status = "cancelled" THEN 1 END) as cancelled,
                COUNT(CASE WHEN status = "no_show" THEN 1 END) as no_show,
                COUNT(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN 1 END) as created_this_month,
                COUNT(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN 1 END) as created_last_month,
                COUNT(CASE WHEN MONTH(appointment_date) = ? AND YEAR(appointment_date) = ?
                      AND status != "cancelled" THEN 1 END) as scheduled_this_month,
                COUNT(CASE WHEN MONTH(appointment_date) = ? AND YEAR(appointment_date) = ?
                      AND status = "completed" THEN 1 END) as completed_this_month,
                COUNT(CASE WHEN DATE(appointment_date) = ? THEN 1 END) as today,
                COUNT(CASE WHEN DATE(appointment_date) BETWEEN ? AND ? THEN 1 END) as this_week,
                COUNT(CASE WHEN DATE(appointment_date) = ? AND status IN ("checked_in", "waiting") THEN 1 END) as waiting_today,
                COUNT(CASE WHEN DATE(appointment_date) = ? AND status = "in_consultation" THEN 1 END) as in_consultation_today,
                COUNT(CASE WHEN DATE(appointment_date) = ? AND status = "completed" THEN 1 END) as completed_today
            ', [
                now()->month, now()->year,
                now()->subMonth()->month, now()->subMonth()->year,
                now()->month, now()->year,
                now()->month, now()->year,
                $today,
                $startOfWeek, $endOfWeek,
                $today,
                $today,
                $today,
            ])
            ->first();
    }

    /**
     * Statistiques revenus (agrégées)
     */
    private function getRevenueStats(): object
    {
        $lastWeek = now()->subDays(7)->toDateTimeString();

        return DB::table('invoices')
            ->selectRaw('
                COALESCE(SUM(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN total ELSE 0 END), 0) as revenue_this_month,
                COALESCE(SUM(CASE WHEN MONTH(created_at) = ? AND YEAR(created_at) = ? THEN total ELSE 0 END), 0) as revenue_last_month,
                COALESCE(SUM(CASE WHEN created_at >= ? THEN total ELSE 0 END), 0) as revenue_this_week,
                COALESCE(SUM(CASE WHEN payment_status = "paid" THEN total ELSE 0 END), 0) as total_paid,
                COALESCE(SUM(CASE WHEN payment_status = "pending" THEN total ELSE 0 END), 0) as total_pending,
                COALESCE(SUM(CASE WHEN payment_status = "overdue" THEN total ELSE 0 END), 0) as total_overdue,
                COUNT(CASE WHEN payment_status = "paid" THEN 1 END) as invoices_paid,
                COUNT(CASE WHEN payment_status = "pending" THEN 1 END) as invoices_pending,
                COUNT(CASE WHEN payment_status = "overdue" THEN 1 END) as invoices_overdue
            ', [
                now()->month, now()->year,
                now()->subMonth()->month, now()->subMonth()->year,
                $lastWeek,
            ])
            ->first();
    }

    /**
     * Statistiques médecins (agrégées)
     */
    private function getDoctorStats(): object
    {
        return DB::table('doctors')
            ->join('users', 'doctors.user_id', '=', 'users.id')
            ->whereNull('doctors.deleted_at')
            ->selectRaw('
                COUNT(*) as total_doctors,
                COUNT(CASE WHEN users.email_verified_at IS NOT NULL THEN 1 END) as active_doctors
            ')
            ->first();
    }

    /**
     * Alertes inventaire (agrégées)
     */
    private function getInventoryAlerts(): array
    {
        $lowStock = MedicalInventoryItem::whereColumn('quantity', '<=', 'minimum_stock')
            ->where('quantity', '>', 0)
            ->count();

        $expired = MedicalInventoryItem::where('expiration_date', '<', now())
            ->count();

        $expiringSoon = MedicalInventoryItem::whereBetween('expiration_date', [
            now(),
            now()->addDays(30),
        ])->count();

        return [
            'low_stock' => $lowStock,
            'expired' => $expired,
            'expiring_soon' => $expiringSoon,
        ];
    }
}
