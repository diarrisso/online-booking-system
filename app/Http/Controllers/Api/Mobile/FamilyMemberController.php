<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\FamilyMember;
use Illuminate\Http\Request;

class FamilyMemberController extends Controller
{
    /**
     * Get all family members for authenticated patient
     */
    public function index(Request $request)
    {
        $patient = $request->user()->patient;

        $familyMembers = FamilyMember::where('patient_id', $patient->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($member) {
                return [
                    'id' => $member->id,
                    'first_name' => $member->first_name,
                    'last_name' => $member->last_name,
                    'full_name' => $member->full_name,
                    'relationship' => $member->relationship,
                    'date_of_birth' => $member->date_of_birth?->format('Y-m-d'),
                    'age' => $member->age,
                    'phone' => $member->phone,
                    'email' => $member->email,
                    'gender' => $member->gender,
                    'blood_type' => $member->blood_type,
                    'allergies' => $member->allergies,
                    'medical_notes' => $member->medical_notes,
                    'created_at' => $member->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $familyMembers,
        ]);
    }

    /**
     * Get a specific family member
     */
    public function show(Request $request, $id)
    {
        $patient = $request->user()->patient;

        $familyMember = FamilyMember::where('patient_id', $patient->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $familyMember,
        ]);
    }

    /**
     * Add a new family member
     */
    public function store(Request $request)
    {
        $patient = $request->user()->patient;

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'relationship' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'gender' => 'nullable|in:male,female,other',
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
            'medical_notes' => 'nullable|string',
        ]);

        $familyMember = FamilyMember::create([
            'patient_id' => $patient->id,
            ...$validated,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Membre de la famille ajouté avec succès',
            'data' => $familyMember,
        ], 201);
    }

    /**
     * Update a family member
     */
    public function update(Request $request, $id)
    {
        $patient = $request->user()->patient;

        $familyMember = FamilyMember::where('patient_id', $patient->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'relationship' => 'sometimes|string|max:255',
            'date_of_birth' => 'sometimes|date|before:today',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'gender' => 'nullable|in:male,female,other',
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
            'medical_notes' => 'nullable|string',
        ]);

        $familyMember->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Membre de la famille mis à jour',
            'data' => $familyMember->fresh(),
        ]);
    }

    /**
     * Delete a family member
     */
    public function destroy(Request $request, $id)
    {
        $patient = $request->user()->patient;

        $familyMember = FamilyMember::where('patient_id', $patient->id)
            ->findOrFail($id);

        $familyMember->delete();

        return response()->json([
            'success' => true,
            'message' => 'Membre de la famille supprimé',
        ]);
    }
}
