<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrescriptionTemplate;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PrescriptionTemplateController extends Controller
{
    public function index(Request $request)
    {
        $query = PrescriptionTemplate::with(['doctor.user', 'createdBy'])
            ->latest();

        // Filter by category
        if ($request->category) {
            $query->where('category', $request->category);
        }

        // Filter by doctor
        if ($request->doctor_id) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // Show only active templates
        if ($request->active_only) {
            $query->where('is_active', true);
        }

        // Search
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $templates = $query->paginate(15);

        return Inertia::render('Admin/PrescriptionTemplates/Index', [
            'templates' => $templates,
            'filters' => $request->only(['category', 'doctor_id', 'active_only', 'search']),
            'doctors' => Doctor::with('user')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/PrescriptionTemplates/Create', [
            'doctors' => Doctor::with('user')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'doctor_id' => 'nullable|exists:doctors,id',
            'category' => 'required|in:common,chronic,seasonal,specialty,other',
            'medications' => 'required|array|min:1',
            'medications.*.name' => 'required|string',
            'medications.*.dosage' => 'required|string',
            'medications.*.frequency' => 'required|string',
            'medications.*.duration' => 'nullable|string',
            'medications.*.instructions' => 'nullable|string',
            'general_instructions' => 'nullable|string',
            'warnings' => 'nullable|string',
            'is_renewable' => 'boolean',
            'prescription_type' => 'required|in:initial,chronic,acute,preventive',
            'requires_id_verification' => 'boolean',
            'is_narcotic' => 'boolean',
            'is_public' => 'boolean',
            'is_active' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $validated['created_by'] = auth()->id();
            $template = PrescriptionTemplate::create($validated);

            DB::commit();

            return redirect()->route('admin.prescription-templates.index')
                ->with('success', 'Modèle d\'ordonnance créé avec succès');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la création: ' . $e->getMessage()]);
        }
    }

    public function show(PrescriptionTemplate $prescriptionTemplate)
    {
        $prescriptionTemplate->load(['doctor.user', 'createdBy']);

        return Inertia::render('Admin/PrescriptionTemplates/Show', [
            'template' => $prescriptionTemplate,
        ]);
    }

    public function edit(PrescriptionTemplate $prescriptionTemplate)
    {
        $prescriptionTemplate->load(['doctor.user']);

        return Inertia::render('Admin/PrescriptionTemplates/Edit', [
            'template' => $prescriptionTemplate,
            'doctors' => Doctor::with('user')->get(),
        ]);
    }

    public function update(Request $request, PrescriptionTemplate $prescriptionTemplate)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'doctor_id' => 'nullable|exists:doctors,id',
            'category' => 'required|in:common,chronic,seasonal,specialty,other',
            'medications' => 'required|array|min:1',
            'medications.*.name' => 'required|string',
            'medications.*.dosage' => 'required|string',
            'medications.*.frequency' => 'required|string',
            'medications.*.duration' => 'nullable|string',
            'medications.*.instructions' => 'nullable|string',
            'general_instructions' => 'nullable|string',
            'warnings' => 'nullable|string',
            'is_renewable' => 'boolean',
            'prescription_type' => 'required|in:initial,chronic,acute,preventive',
            'requires_id_verification' => 'boolean',
            'is_narcotic' => 'boolean',
            'is_public' => 'boolean',
            'is_active' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $prescriptionTemplate->update($validated);

            DB::commit();

            return redirect()->route('admin.prescription-templates.index')
                ->with('success', 'Modèle d\'ordonnance mis à jour avec succès');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()]);
        }
    }

    public function destroy(PrescriptionTemplate $prescriptionTemplate)
    {
        try {
            $prescriptionTemplate->delete();
            return redirect()->route('admin.prescription-templates.index')
                ->with('success', 'Modèle d\'ordonnance supprimé avec succès');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la suppression: ' . $e->getMessage()]);
        }
    }

    /**
     * Get templates available for a specific doctor
     */
    public function getForDoctor(Request $request, Doctor $doctor)
    {
        $templates = PrescriptionTemplate::availableFor($doctor->id)
            ->with(['doctor.user', 'createdBy'])
            ->get();

        return response()->json(['templates' => $templates]);
    }

    /**
     * Use a template to create a new prescription
     */
    public function use(PrescriptionTemplate $prescriptionTemplate)
    {
        $prescriptionTemplate->incrementUsage();

        // Return template data to be used in prescription creation
        return redirect()->route('admin.prescriptions.create', [
            'template_id' => $prescriptionTemplate->id,
        ]);
    }
}
