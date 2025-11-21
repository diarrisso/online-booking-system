<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffLeave;
use App\Models\StaffLeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StaffLeaveController extends Controller
{
    /**
     * Display leave requests with advanced filtering
     */
    public function index(Request $request): Response
    {
        $leaves = QueryBuilder::for(StaffLeave::class)
            ->with(['staff', 'approver'])
            ->allowedFilters([
                // Exact filters
                AllowedFilter::exact('status'),
                AllowedFilter::exact('leave_type'),
                AllowedFilter::exact('staff_id'),

                // Date range filters
                AllowedFilter::callback('from_date', function ($query, $value) {
                    $query->whereDate('start_date', '>=', $value);
                }),
                AllowedFilter::callback('to_date', function ($query, $value) {
                    $query->whereDate('end_date', '<=', $value);
                }),

                // Model scopes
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
            ->paginate($request->get('per_page', 20))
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
            'filters' => $request->only([
                'status',
                'leave_type',
                'staff_id',
                'from_date',
                'to_date',
                'sort',
                'per_page',
            ]),
        ]);
    }

    /**
     * Show create leave request form
     */
    public function create(): Response
    {
        $staff = Staff::query()->active()->get();

        return Inertia::render('Admin/Staff/Leaves/Create', [
            'staff' => $staff,
        ]);
    }

    /**
     * Show leave request details
     */
    public function show(StaffLeave $leave): Response
    {
        $leave->load(['staff', 'approver']);

        return Inertia::render('Admin/Staff/Leaves/Show', [
            'leave' => $leave,
        ]);
    }

    /**
     * Show edit leave request form
     */
    public function edit(StaffLeave $leave): Response
    {
        $leave->load(['staff', 'approver']);
        $staff = Staff::query()->active()->get();

        return Inertia::render('Admin/Staff/Leaves/Edit', [
            'leave' => $leave,
            'staff' => $staff,
        ]);
    }

    /**
     * Update leave request
     */
    public function update(Request $request, StaffLeave $leave)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'leave_type' => 'required|in:vacation,sick_leave,maternity,paternity,unpaid,compensatory,training,other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            // Calculate total days
            $start = new \DateTime($validated['start_date']);
            $end = new \DateTime($validated['end_date']);
            $validated['total_days'] = $start->diff($end)->days + 1;

            $leave->update($validated);

            DB::commit();

            Log::info('Leave request updated', [
                'leave_id' => $leave->id,
                'staff_id' => $validated['staff_id'],
                'admin_id' => auth()->id(),
            ]);

            return redirect()->route('admin.staff-leaves.index')
                ->with('success', 'Demande de conge mise a jour avec succes');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update leave request', [
                'leave_id' => $leave->id,
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors de la mise a jour: '.$e->getMessage());
        }
    }

    /**
     * Store leave request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'leave_type' => 'required|in:vacation,sick_leave,maternity,paternity,unpaid,compensatory,training,other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'medical_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        DB::beginTransaction();

        try {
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

            $leave = StaffLeave::create($validated);

            DB::commit();

            Log::info('Leave request created', [
                'leave_id' => $leave->id,
                'staff_id' => $validated['staff_id'],
                'admin_id' => auth()->id(),
            ]);

            return redirect()->route('admin.staff-leaves.index')
                ->with('success', 'Demande de congé créée avec succès');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create leave request', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors de la création: '.$e->getMessage());
        }
    }

    /**
     * Approve leave request
     */
    public function approve(Request $request, StaffLeave $leave)
    {
        DB::beginTransaction();

        try {
            $leave->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            // Update leave balance
            $this->updateLeaveBalance($leave);

            DB::commit();

            Log::info('Leave request approved', [
                'leave_id' => $leave->id,
                'staff_id' => $leave->staff_id,
                'approver_id' => auth()->id(),
            ]);

            return redirect()->back()
                ->with('success', 'Congé approuvé avec succès');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to approve leave', [
                'leave_id' => $leave->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors de l\'approbation');
        }
    }

    /**
     * Reject leave request
     */
    public function reject(Request $request, StaffLeave $leave)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $leave->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            DB::commit();

            Log::info('Leave request rejected', [
                'leave_id' => $leave->id,
                'staff_id' => $leave->staff_id,
                'approver_id' => auth()->id(),
            ]);

            return redirect()->back()
                ->with('success', 'Congé refusé');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to reject leave', [
                'leave_id' => $leave->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors du rejet');
        }
    }

    /**
     * Delete leave request
     */
    public function destroy(StaffLeave $leave)
    {
        DB::beginTransaction();

        try {
            // Delete medical certificate if exists
            if ($leave->medical_certificate_path) {
                Storage::disk('private')->delete($leave->medical_certificate_path);
            }

            $leave->delete();

            DB::commit();

            Log::info('Leave request deleted', [
                'leave_id' => $leave->id,
                'staff_id' => $leave->staff_id,
                'admin_id' => auth()->id(),
            ]);

            return redirect()->back()
                ->with('success', 'Demande de congé supprimée');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete leave request', [
                'leave_id' => $leave->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression');
        }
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
            'vacation' => 25,
            'sick_leave' => 15,
            'maternity' => 112,
            'paternity' => 28,
            'unpaid' => 0,
            'compensatory' => 10,
            'training' => 5,
            'other' => 0,
            default => 0,
        };
    }
}
