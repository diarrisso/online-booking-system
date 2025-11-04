<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffLeave;
use App\Models\StaffLeaveBalance;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LeaveRequestController extends Controller
{
    /**
     * Display staff member's own leave requests
     */
    public function index(): Response
    {
        $staff = Staff::where('user_id', auth()->id())->firstOrFail();

        $leaves = StaffLeave::where('staff_id', $staff->id)
            ->latest()
            ->paginate(20);

        // Get leave balances for current year
        $balances = StaffLeaveBalance::where('staff_id', $staff->id)
            ->where('year', now()->year)
            ->get()
            ->keyBy('leave_type');

        return Inertia::render('Staff/Leaves/Index', [
            'leaves' => $leaves,
            'balances' => $balances,
            'staff' => $staff,
        ]);
    }

    /**
     * Store a new leave request
     */
    public function store(Request $request)
    {
        $staff = Staff::where('user_id', auth()->id())->firstOrFail();

        $validated = $request->validate([
            'leave_type' => 'required|in:annual,sick,maternity,paternity,unpaid,compensatory',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'medical_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // Calculate total days
        $startDate = new \DateTime($validated['start_date']);
        $endDate = new \DateTime($validated['end_date']);
        $totalDays = $startDate->diff($endDate)->days + 1;

        // Check if enough leave balance for paid leave types
        if (in_array($validated['leave_type'], ['annual', 'sick', 'compensatory'])) {
            $balance = StaffLeaveBalance::firstOrCreate(
                [
                    'staff_id' => $staff->id,
                    'year' => now()->year,
                    'leave_type' => $validated['leave_type'],
                ],
                [
                    'total_days' => $this->getDefaultLeaveDays($validated['leave_type']),
                    'used_days' => 0,
                    'remaining_days' => $this->getDefaultLeaveDays($validated['leave_type']),
                ]
            );

            if ($balance->remaining_days < $totalDays) {
                return back()->withErrors([
                    'leave_type' => "Solde insuffisant. Il vous reste {$balance->remaining_days} jour(s) de {$this->getLeaveTypeLabel($validated['leave_type'])}.",
                ]);
            }
        }

        // Handle medical certificate upload if provided
        $certificatePath = null;
        if ($request->hasFile('medical_certificate')) {
            $certificatePath = $request->file('medical_certificate')->store('leave-certificates', 'private');
        }

        // Create leave request
        StaffLeave::create([
            'staff_id' => $staff->id,
            'leave_type' => $validated['leave_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_days' => $totalDays,
            'reason' => $validated['reason'],
            'status' => 'pending',
            'medical_certificate_path' => $certificatePath,
        ]);

        return redirect()->route('staff.leaves.index')
            ->with('success', 'Demande de congé soumise avec succès');
    }

    /**
     * Cancel a pending leave request
     */
    public function destroy(StaffLeave $leave)
    {
        $staff = Staff::where('user_id', auth()->id())->firstOrFail();

        // Only allow canceling own pending requests
        if ($leave->staff_id !== $staff->id) {
            abort(403, 'Non autorisé');
        }

        if ($leave->status !== 'pending') {
            return back()->withErrors([
                'error' => 'Vous ne pouvez annuler que les demandes en attente.',
            ]);
        }

        $leave->delete();

        return redirect()->route('staff.leaves.index')
            ->with('success', 'Demande de congé annulée');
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
            'compensatory' => 10,
            default => 0,
        };
    }

    /**
     * Get leave type label in French
     */
    private function getLeaveTypeLabel(string $type): string
    {
        return match ($type) {
            'annual' => 'congés annuels',
            'sick' => 'congés maladie',
            'maternity' => 'congé maternité',
            'paternity' => 'congé paternité',
            'compensatory' => 'congés compensatoires',
            default => 'congés',
        };
    }
}
