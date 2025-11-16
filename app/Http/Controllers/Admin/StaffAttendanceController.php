<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffAttendance;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StaffAttendanceController extends Controller
{
    /**
     * Display attendance records
     */
    public function index(Request $request): Response
    {
        $startDate = $request->input('filter.start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('filter.end_date', now()->endOfMonth()->toDateString());

        $attendance = QueryBuilder::for(StaffAttendance::class)
            ->allowedFilters([
                AllowedFilter::scope('status'),
                AllowedFilter::scope('staff_id', 'forStaff'),
                AllowedFilter::scope('start_date', 'dateBetween'),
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
            ->with('staff')
            ->whereBetween('date', [$startDate, $endDate])
            ->paginate($request->input('per_page', 30))
            ->withQueryString();

        $staff = Staff::query()->active()->get();

        $stats = [
            'present' => StaffAttendance::query()->dateBetween($startDate, $endDate)->present()->count(),
            'late' => StaffAttendance::query()->dateBetween($startDate, $endDate)->late()->count(),
            'absent' => StaffAttendance::query()->dateBetween($startDate, $endDate)->absent()->count(),
        ];

        return Inertia::render('Admin/Staff/Attendance', [
            'attendance' => $attendance,
            'staff' => $staff,
            'stats' => $stats,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                ...$request->only(['filter', 'sort']),
            ],
        ]);
    }

    /**
     * Clock in
     */
    public function clockIn(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'nullable|date',
        ]);

        $date = $validated['date'] ?? now()->toDateString();

        // Check if already clocked in today
        $existing = StaffAttendance::where('staff_id', $validated['staff_id'])
            ->where('date', $date)
            ->first();

        if ($existing && $existing->clock_in) {
            return back()->with('error', 'Déjà pointé aujourd\'hui');
        }

        StaffAttendance::updateOrCreate(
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

        return back()->with('success', 'Pointage d\'entrée enregistré');
    }

    /**
     * Clock out
     */
    public function clockOut(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'nullable|date',
        ]);

        $date = $validated['date'] ?? now()->toDateString();

        $attendance = StaffAttendance::where('staff_id', $validated['staff_id'])
            ->where('date', $date)
            ->first();

        if (! $attendance || ! $attendance->clock_in) {
            return back()->with('error', 'Aucun pointage d\'entrée trouvé');
        }

        if ($attendance->clock_out) {
            return back()->with('error', 'Déjà pointé en sortie');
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

        return back()->with('success', 'Pointage de sortie enregistré');
    }

    /**
     * Mark absence
     */
    public function markAbsence(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        StaffAttendance::create([
            'staff_id' => $validated['staff_id'],
            'date' => $validated['date'],
            'status' => 'absent',
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Absence enregistrée');
    }

    /**
     * Update attendance record
     */
    public function update(Request $request, StaffAttendance $attendance)
    {
        $validated = $request->validate([
            'clock_in' => 'nullable|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,late,absent,half_day,on_leave',
            'notes' => 'nullable|string',
        ]);

        $attendance->update($validated);

        return back()->with('success', 'Présence mise à jour');
    }

    /**
     * Delete attendance record
     */
    public function destroy(StaffAttendance $attendance)
    {
        $attendance->delete();

        return back()->with('success', 'Enregistrement supprimé');
    }
}
