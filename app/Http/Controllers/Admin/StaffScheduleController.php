<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffSchedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StaffScheduleController extends Controller
{
    /**
     * Display staff schedules with advanced filtering
     */
    public function index(Request $request): Response
    {
        $startDate = $request->input('from_date', now()->startOfWeek()->toDateString());
        $endDate = $request->input('to_date', now()->endOfWeek()->toDateString());

        $schedules = QueryBuilder::for(StaffSchedule::class)
            ->with(['staff'])
            ->allowedFilters([
                // Exact filters
                AllowedFilter::exact('status'),
                AllowedFilter::exact('staff_id'),
                AllowedFilter::exact('shift_type'),

                // Date range filters
                AllowedFilter::callback('from_date', function ($query, $value) {
                    $query->whereDate('date', '>=', $value);
                }),
                AllowedFilter::callback('to_date', function ($query, $value) {
                    $query->whereDate('date', '<=', $value);
                }),

                // Model scopes
                AllowedFilter::scope('staff_id', 'forStaff'),
                AllowedFilter::scope('shift_type', 'shiftType'),
                AllowedFilter::scope('status'),
                AllowedFilter::scope('today'),
                AllowedFilter::scope('this_week', 'thisWeek'),
            ])
            ->allowedSorts([
                'date',
                'start_time',
                'end_time',
                'shift_type',
                'status',
            ])
            ->defaultSort('date')
            ->whereBetween('date', [$startDate, $endDate])
            ->paginate($request->get('per_page', 50))
            ->withQueryString();

        $staff = Staff::query()->active()->get();

        return Inertia::render('Admin/Staff/Schedule', [
            'schedules' => $schedules,
            'staff' => $staff,
            'filters' => [
                'from_date' => $startDate,
                'to_date' => $endDate,
                ...$request->only([
                    'status',
                    'staff_id',
                    'shift_type',
                    'sort',
                    'per_page',
                ]),
            ],
        ]);
    }

    /**
     * Store new schedule
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'shift_type' => 'required|in:morning,afternoon,night,full_day',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $validated['status'] = 'scheduled';

            $schedule = StaffSchedule::create($validated);

            DB::commit();

            Log::info('Schedule created', [
                'schedule_id' => $schedule->id,
                'staff_id' => $validated['staff_id'],
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Planning créé avec succès',
                'schedule' => $schedule->load('staff'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create schedule', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update schedule
     */
    public function update(Request $request, StaffSchedule $schedule): JsonResponse
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i|after:break_start',
            'shift_type' => 'required|in:morning,afternoon,night,full_day',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'nullable|in:scheduled,completed,cancelled,no_show',
        ]);

        DB::beginTransaction();

        try {
            $schedule->update($validated);

            DB::commit();

            Log::info('Schedule updated', [
                'schedule_id' => $schedule->id,
                'staff_id' => $schedule->staff_id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Planning mis à jour avec succès',
                'schedule' => $schedule->fresh('staff'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update schedule', [
                'schedule_id' => $schedule->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification',
            ], 500);
        }
    }

    /**
     * Delete schedule
     */
    public function destroy(StaffSchedule $schedule): JsonResponse
    {
        DB::beginTransaction();

        try {
            $schedule->delete();

            DB::commit();

            Log::info('Schedule deleted', [
                'schedule_id' => $schedule->id,
                'staff_id' => $schedule->staff_id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Planning supprimé avec succès',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete schedule', [
                'schedule_id' => $schedule->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression',
            ], 500);
        }
    }
}
