<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StaffController extends Controller
{
    /**
     * Display staff list
     */
    public function index(Request $request): Response
    {
        $staff = QueryBuilder::for(Staff::class)
            ->allowedFilters([
                AllowedFilter::scope('search'),
                AllowedFilter::scope('position'),
                AllowedFilter::scope('status'),
                AllowedFilter::scope('employment_type', 'employmentType'),
                AllowedFilter::scope('active'),
                AllowedFilter::scope('on_leave', 'onLeave'),
                AllowedFilter::scope('full_time', 'fullTime'),
            ])
            ->allowedSorts([
                'first_name',
                'last_name',
                'email',
                'employee_number',
                'position',
                'status',
                'hire_date',
                'created_at',
            ])
            ->defaultSort('-created_at')
            ->with('user')
            ->paginate($request->input('per_page', 20))
            ->withQueryString();

        $stats = [
            'total' => Staff::count(),
            'active' => Staff::query()->active()->count(),
            'on_leave' => Staff::query()->onLeave()->count(),
            'full_time' => Staff::query()->fullTime()->count(),
        ];

        return Inertia::render('Admin/Staff/Index', [
            'staff' => $staff,
            'stats' => $stats,
            'filters' => $request->only(['filter', 'sort']),
        ]);
    }

    /**
     * Show create staff form
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Staff/Create');
    }

    /**
     * Store new staff member
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'phone' => 'required|string',
            'employee_number' => 'required|string|unique:staff,employee_number',
            'position' => 'required|in:nurse,receptionist,technician,administrator,cleaner,security,other',
            'employment_type' => 'required|in:full_time,part_time,contract,intern',
            'hire_date' => 'required|date',
            'contract_end_date' => 'nullable|date|after:hire_date',
            'hourly_rate' => 'nullable|numeric|min:0',
            'weekly_hours' => 'nullable|integer|min:0|max:168',
            'specialization' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'qualifications' => 'nullable|array',
            'emergency_contact' => 'nullable|array',
            'emergency_contact.name' => 'nullable|string',
            'emergency_contact.phone' => 'nullable|string',
            'emergency_contact.relationship' => 'nullable|string',
            'password' => 'required|string|min:8',
        ]);

        // Create user account
        $user = User::create([
            'name' => $validated['first_name'].' '.$validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Assign staff role
        $user->roles()->attach(\App\Models\Role::where('name', 'staff')->first());

        // Create staff record
        $validated['user_id'] = $user->id;
        $validated['status'] = 'active';
        unset($validated['password']);

        Staff::create($validated);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Membre du personnel créé avec succès');
    }

    /**
     * Show staff details
     */
    public function show(Staff $staff): Response
    {
        $staff->load([
            'user',
            'schedules' => fn ($q) => $q->latest()->limit(10),
            'attendance' => fn ($q) => $q->latest()->limit(10),
            'leaves' => fn ($q) => $q->latest()->limit(10),
            'evaluations' => fn ($q) => $q->latest()->limit(5),
        ]);

        return Inertia::render('Admin/Staff/Show', [
            'staff' => $staff,
        ]);
    }

    /**
     * Show edit form
     */
    public function edit(Staff $staff): Response
    {
        $staff->load('user');

        return Inertia::render('Admin/Staff/Edit', [
            'staff' => $staff,
        ]);
    }

    /**
     * Update staff member
     */
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,'.$staff->id,
            'phone' => 'required|string',
            'position' => 'required|in:nurse,receptionist,technician,administrator,cleaner,security,other',
            'employment_type' => 'required|in:full_time,part_time,contract,intern',
            'contract_end_date' => 'nullable|date',
            'hourly_rate' => 'nullable|numeric|min:0',
            'weekly_hours' => 'nullable|integer|min:0|max:168',
            'specialization' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'qualifications' => 'nullable|array',
            'emergency_contact' => 'nullable|array',
            'status' => 'required|in:active,on_leave,suspended,terminated',
        ]);

        $staff->update($validated);

        // Update user email if changed
        if ($staff->user && $staff->user->email !== $validated['email']) {
            $staff->user->update([
                'email' => $validated['email'],
                'name' => $validated['first_name'].' '.$validated['last_name'],
            ]);
        }

        return redirect()->route('admin.staff.index')
            ->with('success', 'Membre du personnel mis à jour avec succès');
    }

    /**
     * Delete staff member
     */
    public function destroy(Staff $staff)
    {
        $staff->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Membre du personnel supprimé avec succès');
    }
}
