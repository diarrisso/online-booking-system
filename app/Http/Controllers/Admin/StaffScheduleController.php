<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffSchedule;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StaffScheduleController extends Controller
{
    /**
     * Display staff schedules (calendar view)
     */
    public function index(Request $request): Response
    {
        $startDate = $request->start_date ?? now()->startOfWeek()->toDateString();
        $endDate = $request->end_date ?? now()->endOfWeek()->toDateString();

        $schedules = StaffSchedule::with('staff')
            ->whereBetween('date', [$startDate, $endDate])
            ->when($request->staff_id, fn ($q) => $q->where('staff_id', $request->staff_id))
            ->get();

        $staff = Staff::where('status', 'active')->get();

        return Inertia::render('Admin/Staff/Schedule', [
            'schedules' => $schedules,
            'staff' => $staff,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'staff_id' => $request->staff_id,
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
