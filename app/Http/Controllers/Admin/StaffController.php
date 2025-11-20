<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use App\QueryFilters\SearchFilter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StaffController extends Controller
{
    /**
     * Display staff list with advanced filtering
     */
    public function index(Request $request): Response
    {
        $staff = QueryBuilder::for(Staff::class)
            ->with(['user'])
            ->allowedFilters([
                // Multi-column search using custom filter
                AllowedFilter::custom('search', new SearchFilter([
                    'first_name',
                    'last_name',
                    'email',
                    'employee_number',
                    'phone',
                ])),

                // Exact filters
                AllowedFilter::exact('position'),
                AllowedFilter::exact('employment_type'),

                // Model scopes
                AllowedFilter::scope('active'),
                AllowedFilter::scope('status'),
                AllowedFilter::scope('employment_type', 'employmentType'),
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
            ->paginate($request->get('per_page', 20))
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
            'filters' => $request->only([
                'search',
                'position',
                'employment_type',
                'sort',
                'per_page',
            ]),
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
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email|unique:users,email',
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

        DB::beginTransaction();

        try {
            // Create user account
            $user = User::create([
                'name' => $validated['first_name'].' '.$validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);

            // Assign staff role
            $staffRole = Role::where('name', 'staff')->first();
            if ($staffRole) {
                $user->assignRole($staffRole);
            }

            // Create staff record
            $validated['user_id'] = $user->id;
            $validated['status'] = 'active';
            unset($validated['password']);

            $staff = Staff::create($validated);

            DB::commit();

            Log::info('Staff member created', [
                'staff_id' => $staff->id,
                'user_id' => $user->id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Membre du personnel créé avec succès',
                'staff' => $staff->load('user'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create staff member', [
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
    public function update(Request $request, Staff $staff): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,'.$staff->id.'|unique:users,email,'.$staff->user_id,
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

        DB::beginTransaction();

        try {
            $staff->update($validated);

            // Update user email and name if changed
            if ($staff->user) {
                $userUpdate = [];

                if ($staff->user->email !== $validated['email']) {
                    $userUpdate['email'] = $validated['email'];
                }

                $fullName = $validated['first_name'].' '.$validated['last_name'];
                if ($staff->user->name !== $fullName) {
                    $userUpdate['name'] = $fullName;
                }

                if (!empty($userUpdate)) {
                    $staff->user->update($userUpdate);
                }
            }

            DB::commit();

            Log::info('Staff member updated', [
                'staff_id' => $staff->id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Membre du personnel mis à jour avec succès',
                'staff' => $staff->fresh('user'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update staff member', [
                'staff_id' => $staff->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification',
            ], 500);
        }
    }

    /**
     * Delete staff member
     */
    public function destroy(Staff $staff): JsonResponse
    {
        DB::beginTransaction();

        try {
            $userId = $staff->user_id;
            $staff->delete();

            // Delete associated user
            User::find($userId)?->delete();

            DB::commit();

            Log::info('Staff member deleted', [
                'staff_id' => $staff->id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Membre du personnel supprimé avec succès',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete staff member', [
                'staff_id' => $staff->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression',
            ], 500);
        }
    }
}
