<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AccessLogsController extends Controller
{
    public function index(Request $request)
    {
        $query = AccessLog::query()
            ->with(['user', 'patient'])
            ->latest();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%");
            });
        }

        // Filter by user
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by patient
        if ($request->has('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        // Filter by action
        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        // Filter by date range
        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $logs = $query->paginate(15)->withQueryString();

        return Inertia::render('Admin/AccessLogs/Index', [
            'logs' => $logs,
            'filters' => $request->only(['search', 'user_id', 'patient_id', 'action', 'from_date', 'to_date']),
        ]);
    }

    public function show(AccessLog $accessLog)
    {
        $accessLog->load(['user', 'patient']);

        return Inertia::render('Admin/Security/AccessLogDetails', [
            'log' => $accessLog,
        ]);
    }

    public function export(Request $request)
    {
        $query = AccessLog::query()
            ->with(['user', 'patient'])
            ->latest();

        // Apply same filters as index
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%");
            });
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $logs = $query->get();

        // Generate CSV
        $filename = 'access_logs_'.now()->format('Y-m-d_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');

            // CSV header
            fputcsv($file, [
                'ID',
                'Date/Heure',
                'Utilisateur',
                'Email',
                'Patient',
                'Action',
                'Adresse IP',
                'User Agent',
                'Détails',
            ]);

            // CSV rows
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->user?->name ?? 'N/A',
                    $log->user?->email ?? 'N/A',
                    $log->patient?->user?->name ?? ($log->patient?->first_name.' '.$log->patient?->last_name) ?? 'N/A',
                    $log->action,
                    $log->ip_address,
                    $log->user_agent,
                    $log->description ?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function destroy(AccessLog $accessLog)
    {
        $accessLog->delete();

        return redirect()
            ->route('admin.access-logs.index')
            ->with('success', 'Journal d\'accès supprimé avec succès.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:access_logs,id',
        ]);

        AccessLog::whereIn('id', $request->ids)->delete();

        return redirect()
            ->route('admin.access-logs.index')
            ->with('success', count($request->ids).' journaux supprimés avec succès.');
    }
}
