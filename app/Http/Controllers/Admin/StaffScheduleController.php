<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffSchedule;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StaffScheduleController extends Controller
{
    /**
     * Display staff schedules (calendar view)
     */
    public function index(Request $request): Response
    {
        $startDate = $request->input('filter.start_date', now()->startOfWeek()->toDateString());
        $endDate = $request->input('filter.end_date', now()->endOfWeek()->toDateString());

        $schedules = QueryBuilder::for(StaffSchedule::class)
            ->allowedFilters([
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
            ->with('staff')
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $staff = Staff::query()->active()->get();

        return Inertia::render('Admin/Staff/Schedule', [
            'schedules' => $schedules,
            'staff' => $staff,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                ...$request->only(['filter', 'sort']),
            ],
        ]);
    }

    /**
     * Store new schedule
     */
    public function store(Request $request)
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

        $validated['status'] = 'scheduled';

        StaffSchedule::create($validated);

        return back()->with('success', 'Planning créé avec succès');
    }

    /**
     * Update schedule
     */
    public function update(Request $request, StaffSchedule $schedule)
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

        $schedule->update($validated);

        return back()->with('success', 'Planning mis à jour avec succès');
    }

    /**
     * Delete schedule
     */
    public function destroy(StaffSchedule $schedule)
    {
        $schedule->delete();

        return back()->with('success', 'Planning supprimé avec succès');
    }
}
