<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\PrescriptionTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PrescriptionTemplateController extends Controller
{
    public function index(Request $request)
    {
        $templates = QueryBuilder::for(PrescriptionTemplate::class)
            ->with(['doctor.user', 'createdBy'])
            ->allowedFilters([
                AllowedFilter::partial('search', 'name'),
                AllowedFilter::exact('category'),
                AllowedFilter::exact('doctor_id'),
                AllowedFilter::exact('prescription_type'),
                AllowedFilter::exact('is_active'),
                AllowedFilter::exact('is_public'),
            ])
            ->allowedSorts(['name', 'category', 'usage_count', 'created_at'])
            ->defaultSort('-created_at')
            ->paginate($request->get('per_page', 15))
            ->withQueryString();

        return Inertia::render('Admin/PrescriptionTemplates/Index', [
            'templates' => $templates,
            'filters' => $request->only(['filter', 'sort', 'per_page']),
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

            return back()->withErrors(['error' => 'Erreur lors de la création: '.$e->getMessage()]);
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

            return back()->withErrors(['error' => 'Erreur lors de la mise à jour: '.$e->getMessage()]);
        }
    }

    public function destroy(PrescriptionTemplate $prescriptionTemplate)
    {
        try {
            $prescriptionTemplate->delete();

            return redirect()->route('admin.prescription-templates.index')
                ->with('success', 'Modèle d\'ordonnance supprimé avec succès');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la suppression: '.$e->getMessage()]);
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
