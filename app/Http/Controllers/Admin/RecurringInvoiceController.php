<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Patient;
use App\Models\RecurringInvoice;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class RecurringInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $recurringInvoices = QueryBuilder::for(RecurringInvoice::class)
            ->with(['patient.user', 'doctor.user', 'insurance'])
            ->allowedFilters([
                AllowedFilter::exact('status'),
                AllowedFilter::exact('patient_id'),
                AllowedFilter::exact('doctor_id'),
                AllowedFilter::exact('frequency'),
                AllowedFilter::exact('insurance_id'),
            ])
            ->allowedSorts(['next_generation_date', 'total_amount', 'status', 'frequency', 'created_at'])
            ->defaultSort('next_generation_date')
            ->paginate($request->get('per_page', 15))
            ->withQueryString();

        return Inertia::render('Admin/RecurringInvoices/Index', [
            'recurringInvoices' => $recurringInvoices,
            'filters' => $request->only(['filter', 'sort', 'per_page']),
        ]);
    }

    public function create()
    {
        $patients = Patient::with('user')->get()->map(fn ($patient) => [
            'id' => $patient->id,
            'name' => $patient->user->name,
            'email' => $patient->user->email,
        ]);

        $doctors = Doctor::with('user')->get()->map(fn ($doctor) => [
            'id' => $doctor->id,
            'name' => $doctor->user->name,
        ]);

        $insurances = Insurance::all();

        return Inertia::render('Admin/RecurringInvoices/Create', [
            'patients' => $patients,
            'doctors' => $doctors,
            'insurances' => $insurances,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'frequency' => 'required|in:daily,weekly,biweekly,monthly,quarterly,yearly',
            'interval' => 'required|integer|min:1',
            'subtotal' => 'required|numeric|min:0',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'discount' => 'nullable|numeric|min:0',
            'insurance_id' => 'nullable|exists:insurances,id',
            'insurance_coverage' => 'nullable|numeric|min:0',
            'description' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'max_occurrences' => 'nullable|integer|min:1',
            'auto_send_email' => 'nullable|boolean',
            'auto_send_sms' => 'nullable|boolean',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['discount'] = $validated['discount'] ?? 0;
        $validated['insurance_coverage'] = $validated['insurance_coverage'] ?? 0;

        $recurringInvoice = RecurringInvoice::create($validated);

        return redirect()
            ->route('admin.recurring-invoices.show', $recurringInvoice)
            ->with('success', 'Facture récurrente créée avec succès.');
    }

    public function show(RecurringInvoice $recurringInvoice)
    {
        $recurringInvoice->load([
            'patient.user',
            'doctor.user',
            'insurance',
            'generatedInvoices' => function ($query) {
                $query->orderBy('issue_date', 'desc');
            },
            'createdBy',
            'updatedBy',
        ]);

        return Inertia::render('Admin/RecurringInvoices/Show', [
            'recurringInvoice' => $recurringInvoice,
        ]);
    }

    public function edit(RecurringInvoice $recurringInvoice)
    {
        $recurringInvoice->load(['patient.user', 'doctor.user', 'insurance']);

        $patients = Patient::with('user')->get()->map(fn ($patient) => [
            'id' => $patient->id,
            'name' => $patient->user->name,
            'email' => $patient->user->email,
        ]);

        $doctors = Doctor::with('user')->get()->map(fn ($doctor) => [
            'id' => $doctor->id,
            'name' => $doctor->user->name,
        ]);

        $insurances = Insurance::all();

        return Inertia::render('Admin/RecurringInvoices/Edit', [
            'recurringInvoice' => $recurringInvoice,
            'patients' => $patients,
            'doctors' => $doctors,
            'insurances' => $insurances,
        ]);
    }

    public function update(Request $request, RecurringInvoice $recurringInvoice)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'frequency' => 'required|in:daily,weekly,biweekly,monthly,quarterly,yearly',
            'interval' => 'required|integer|min:1',
            'subtotal' => 'required|numeric|min:0',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'discount' => 'nullable|numeric|min:0',
            'insurance_id' => 'nullable|exists:insurances,id',
            'insurance_coverage' => 'nullable|numeric|min:0',
            'description' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'max_occurrences' => 'nullable|integer|min:1',
            'auto_send_email' => 'nullable|boolean',
            'auto_send_sms' => 'nullable|boolean',
        ]);

        $validated['updated_by'] = auth()->id();
        $validated['discount'] = $validated['discount'] ?? 0;
        $validated['insurance_coverage'] = $validated['insurance_coverage'] ?? 0;

        $recurringInvoice->update($validated);

        return redirect()
            ->route('admin.recurring-invoices.show', $recurringInvoice)
            ->with('success', 'Facture récurrente mise à jour avec succès.');
    }

    public function destroy(RecurringInvoice $recurringInvoice)
    {
        $recurringInvoice->delete();

        return redirect()
            ->route('admin.recurring-invoices.index')
            ->with('success', 'Facture récurrente supprimée avec succès.');
    }

    public function pause(RecurringInvoice $recurringInvoice)
    {
        $recurringInvoice->pause();

        return redirect()
            ->route('admin.recurring-invoices.show', $recurringInvoice)
            ->with('success', 'Facture récurrente mise en pause.');
    }

    public function resume(RecurringInvoice $recurringInvoice)
    {
        $recurringInvoice->resume();

        return redirect()
            ->route('admin.recurring-invoices.show', $recurringInvoice)
            ->with('success', 'Facture récurrente réactivée.');
    }

    public function cancel(RecurringInvoice $recurringInvoice)
    {
        $recurringInvoice->cancel();

        return redirect()
            ->route('admin.recurring-invoices.show', $recurringInvoice)
            ->with('success', 'Facture récurrente annulée.');
    }

    public function generateNow(RecurringInvoice $recurringInvoice)
    {
        try {
            $invoice = $recurringInvoice->generateInvoice();

            if ($invoice) {
                return redirect()
                    ->route('admin.invoices.show', $invoice)
                    ->with('success', 'Facture générée avec succès.');
            } else {
                return redirect()
                    ->route('admin.recurring-invoices.show', $recurringInvoice)
                    ->with('error', 'Impossible de générer la facture maintenant.');
            }
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.recurring-invoices.show', $recurringInvoice)
                ->with('error', 'Erreur lors de la génération : '.$e->getMessage());
        }
    }
}
