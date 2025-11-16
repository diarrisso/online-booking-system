<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffLeave;
use App\Models\StaffLeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StaffLeaveController extends Controller
{
    /**
     * Display leave requests
     */
    public function index(Request $request): Response
    {
        $leaves = QueryBuilder::for(StaffLeave::class)
            ->allowedFilters([
                AllowedFilter::scope('status'),
                AllowedFilter::scope('leave_type', 'leaveType'),
                AllowedFilter::scope('staff_id', 'forStaff'),
                AllowedFilter::scope('pending'),
                AllowedFilter::scope('approved'),
                AllowedFilter::scope('rejected'),
                AllowedFilter::scope('current'),
                AllowedFilter::scope('upcoming'),
            ])
            ->allowedSorts([
                'start_date',
                'end_date',
                'total_days',
                'status',
                'leave_type',
                'created_at',
            ])
            ->defaultSort('-created_at')
            ->with(['staff', 'approver'])
            ->paginate($request->input('per_page', 20))
            ->withQueryString();

        $staff = Staff::query()->active()->get();

        $stats = [
            'pending' => StaffLeave::query()->pending()->count(),
            'approved' => StaffLeave::query()->approved()->count(),
            'rejected' => StaffLeave::query()->rejected()->count(),
        ];

        return Inertia::render('Admin/Staff/Leaves', [
            'leaves' => $leaves,
            'staff' => $staff,
            'stats' => $stats,
            'filters' => $request->only(['filter', 'sort']),
        ]);
    }

    /**
     * Store leave request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'leave_type' => 'required|in:annual,sick,maternity,paternity,unpaid,compensatory',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'medical_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // Calculate total days
        $start = new \DateTime($validated['start_date']);
        $end = new \DateTime($validated['end_date']);
        $validated['total_days'] = $start->diff($end)->days + 1;

        // Handle medical certificate upload
        if ($request->hasFile('medical_certificate')) {
            $validated['medical_certificate_path'] = $request->file('medical_certificate')
                ->store('staff/leave-certificates', 'private');
        }

        $validated['status'] = 'pending';

        StaffLeave::create($validated);

        return back()->with('success', 'Demande de congé créée avec succès');
    }

    /**
     * Approve leave request
     */
    public function approve(Request $request, StaffLeave $leave)
    {
        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        // Update leave balance
        $this->updateLeaveBalance($leave);

        return back()->with('success', 'Congé approuvé avec succès');
    }

    /**
     * Reject leave request
     */
    public function reject(Request $request, StaffLeave $leave)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return back()->with('success', 'Congé rejeté');
    }

    /**
     * Delete leave request
     */
    public function destroy(StaffLeave $leave)
    {
        // Delete medical certificate if exists
        if ($leave->medical_certificate_path) {
            Storage::disk('private')->delete($leave->medical_certificate_path);
        }

        $leave->delete();

        return back()->with('success', 'Demande de congé supprimée');
    }

    /**
     * Update staff leave balance
     */
    private function updateLeaveBalance(StaffLeave $leave): void
    {
        $year = now()->year;

        $balance = StaffLeaveBalance::firstOrCreate(
            [
                'staff_id' => $leave->staff_id,
                'year' => $year,
                'leave_type' => $leave->leave_type,
            ],
            [
                'total_days' => $this->getDefaultLeaveDays($leave->leave_type),
                'used_days' => 0,
                'remaining_days' => $this->getDefaultLeaveDays($leave->leave_type),
                'carried_over' => 0,
            ]
        );

        $balance->increment('used_days', $leave->total_days);
        $balance->decrement('remaining_days', $leave->total_days);
    }

    /**
     * Get default leave days by type
     */
    private function getDefaultLeaveDays(string $type): int
    {
        return match ($type) {
            'annual' => 25,
            'sick' => 15,
            'maternity' => 112,
            'paternity' => 28,
            'unpaid' => 0,
            'compensatory' => 10,
            default => 0,
        };
    }
}
