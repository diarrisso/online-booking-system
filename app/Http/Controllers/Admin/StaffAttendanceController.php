<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffAttendance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StaffAttendanceController extends Controller
{
    /**
     * Display attendance records with advanced filtering
     */
    public function index(Request $request): Response
    {
        $startDate = $request->input('from_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('to_date', now()->endOfMonth()->toDateString());

        $attendance = QueryBuilder::for(StaffAttendance::class)
            ->with(['staff'])
            ->allowedFilters([
                // Exact filters
                AllowedFilter::exact('status'),
                AllowedFilter::exact('staff_id'),

                // Date range filters
                AllowedFilter::callback('from_date', function ($query, $value) {
                    $query->whereDate('date', '>=', $value);
                }),
                AllowedFilter::callback('to_date', function ($query, $value) {
                    $query->whereDate('date', '<=', $value);
                }),

                // Model scopes
                AllowedFilter::scope('status'),
                AllowedFilter::scope('staff_id', 'forStaff'),
                AllowedFilter::scope('present'),
                AllowedFilter::scope('late'),
                AllowedFilter::scope('absent'),
                AllowedFilter::scope('today'),
                AllowedFilter::scope('this_week', 'thisWeek'),
                AllowedFilter::scope('this_month', 'thisMonth'),
            ])
            ->allowedSorts([
                'date',
                'clock_in',
                'clock_out',
                'total_minutes',
                'status',
                'created_at',
            ])
            ->defaultSort('-date')
            ->whereBetween('date', [$startDate, $endDate])
            ->paginate($request->get('per_page', 30))
            ->withQueryString();

        $staff = Staff::query()->active()->get();

        $stats = [
            'present' => StaffAttendance::query()->whereBetween('date', [$startDate, $endDate])->present()->count(),
            'late' => StaffAttendance::query()->whereBetween('date', [$startDate, $endDate])->late()->count(),
            'absent' => StaffAttendance::query()->whereBetween('date', [$startDate, $endDate])->absent()->count(),
        ];

        return Inertia::render('Admin/Staff/Attendance', [
            'attendance' => $attendance,
            'staff' => $staff,
            'stats' => $stats,
            'filters' => [
                'from_date' => $startDate,
                'to_date' => $endDate,
                ...$request->only([
                    'status',
                    'staff_id',
                    'sort',
                    'per_page',
                ]),
            ],
        ]);
    }

    /**
     * Clock in
     */
    public function clockIn(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'nullable|date',
        ]);

        DB::beginTransaction();

        try {
            $date = $validated['date'] ?? now()->toDateString();

            // Check if already clocked in today
            $existing = StaffAttendance::where('staff_id', $validated['staff_id'])
                ->where('date', $date)
                ->first();

            if ($existing && $existing->clock_in) {
                return response()->json([
                    'success' => false,
                    'message' => 'Déjà pointé aujourd\'hui',
                ], 422);
            }

            $attendance = StaffAttendance::updateOrCreate(
                [
                    'staff_id' => $validated['staff_id'],
                    'date' => $date,
                ],
                [
                    'clock_in' => now()->format('H:i:s'),
                    'clock_in_ip' => $request->ip(),
                    'status' => 'present',
                ]
            );

            DB::commit();

            Log::info('Staff clocked in', [
                'attendance_id' => $attendance->id,
                'staff_id' => $validated['staff_id'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pointage d\'entrée enregistré',
                'attendance' => $attendance->load('staff'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to clock in', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du pointage',
            ], 500);
        }
    }

    /**
     * Clock out
     */
    public function clockOut(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'nullable|date',
        ]);

        DB::beginTransaction();

        try {
            $date = $validated['date'] ?? now()->toDateString();

            $attendance = StaffAttendance::where('staff_id', $validated['staff_id'])
                ->where('date', $date)
                ->first();

            if (!$attendance || !$attendance->clock_in) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun pointage d\'entrée trouvé',
                ], 422);
            }

            if ($attendance->clock_out) {
                return response()->json([
                    'success' => false,
                    'message' => 'Déjà pointé en sortie',
                ], 422);
            }

            // Calculate total minutes
            $clockIn = new \DateTime($date.' '.$attendance->clock_in);
            $clockOut = new \DateTime($date.' '.now()->format('H:i:s'));
            $totalMinutes = ($clockOut->getTimestamp() - $clockIn->getTimestamp()) / 60;

            // Subtract break time if exists
            if ($attendance->break_start && $attendance->break_end) {
                $breakStart = new \DateTime($date.' '.$attendance->break_start);
                $breakEnd = new \DateTime($date.' '.$attendance->break_end);
                $breakMinutes = ($breakEnd->getTimestamp() - $breakStart->getTimestamp()) / 60;
                $totalMinutes -= $breakMinutes;
            }

            $attendance->update([
                'clock_out' => now()->format('H:i:s'),
                'clock_out_ip' => $request->ip(),
                'total_minutes' => (int) $totalMinutes,
            ]);

            DB::commit();

            Log::info('Staff clocked out', [
                'attendance_id' => $attendance->id,
                'staff_id' => $validated['staff_id'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pointage de sortie enregistré',
                'attendance' => $attendance->load('staff'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to clock out', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du pointage',
            ], 500);
        }
    }

    /**
     * Mark absence
     */
    public function markAbsence(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $attendance = StaffAttendance::create([
                'staff_id' => $validated['staff_id'],
                'date' => $validated['date'],
                'status' => 'absent',
                'notes' => $validated['notes'] ?? null,
            ]);

            DB::commit();

            Log::info('Absence recorded', [
                'attendance_id' => $attendance->id,
                'staff_id' => $validated['staff_id'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Absence enregistrée',
                'attendance' => $attendance->load('staff'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to record absence', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement',
            ], 500);
        }
    }

    /**
     * Update attendance record
     */
    public function update(Request $request, StaffAttendance $attendance): JsonResponse
    {
        $validated = $request->validate([
            'clock_in' => 'nullable|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,late,absent,half_day,on_leave',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $attendance->update($validated);

            DB::commit();

            Log::info('Attendance record updated', [
                'attendance_id' => $attendance->id,
                'staff_id' => $attendance->staff_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Présence mise à jour',
                'attendance' => $attendance->fresh('staff'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update attendance', [
                'attendance_id' => $attendance->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification',
            ], 500);
        }
    }

    /**
     * Delete attendance record
     */
    public function destroy(StaffAttendance $attendance): JsonResponse
    {
        DB::beginTransaction();

        try {
            $attendance->delete();

            DB::commit();

            Log::info('Attendance record deleted', [
                'attendance_id' => $attendance->id,
                'staff_id' => $attendance->staff_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Enregistrement supprimé',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete attendance record', [
                'attendance_id' => $attendance->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression',
            ], 500);
        }
    }
}
