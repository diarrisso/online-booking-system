<?php

namespace App\Http\Controllers\External;

use App\Http\Controllers\Controller;
use App\Models\LaboratoryResult;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display partner dashboard with anonymized patient data
     */
    public function index(): Response
    {
        $partner = Auth::guard('partner')->user();

        // Statistiques du partenaire
        $stats = [
            'total_results' => LaboratoryResult::where('external_partner_id', $partner->id)->count(),
            'pending_results' => LaboratoryResult::where('external_partner_id', $partner->id)
                ->where('status', 'pending')
                ->count(),
            'results_this_month' => LaboratoryResult::where('external_partner_id', $partner->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'results_this_week' => LaboratoryResult::where('external_partner_id', $partner->id)
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),
        ];

        // Résultats récents - DONNÉES ANONYMISÉES
        $recentResults = LaboratoryResult::where('external_partner_id', $partner->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($result) {
                return [
                    'id' => $result->id,
                    'patient_id' => $result->patient_id, // ID uniquement, pas de nom
                    'reference_number' => $result->reference_number,
                    'test_type' => $result->test_type,
                    'test_name' => $result->test_name,
                    'result_date' => $result->result_date->format('d/m/Y'),
                    'status' => $result->status,
                    'is_critical' => $result->is_critical,
                    'created_at' => $result->created_at->format('d/m/Y H:i'),
                ];
            });

        // Résultats en attente - DONNÉES ANONYMISÉES
        $pendingResults = LaboratoryResult::where('external_partner_id', $partner->id)
            ->where('status', 'pending')
            ->orderBy('test_date', 'asc')
            ->limit(5)
            ->get()
            ->map(function ($result) {
                return [
                    'id' => $result->id,
                    'patient_id' => $result->patient_id, // ID uniquement
                    'reference_number' => $result->reference_number,
                    'test_type' => $result->test_type,
                    'test_name' => $result->test_name,
                    'test_date' => $result->test_date?->format('d/m/Y'),
                ];
            });

        return Inertia::render('External/Dashboard', [
            'partner' => [
                'name' => $partner->name,
                'type' => $partner->type,
                'type_label' => $partner->getTypeLabelAttribute(),
            ],
            'stats' => $stats,
            'recentResults' => $recentResults,
            'pendingResults' => $pendingResults,
        ]);
    }
}
