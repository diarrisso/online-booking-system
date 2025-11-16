<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Invoice;
use App\Models\Patient;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class InvoiceController extends Controller
{
    protected $pdfService;

    public function __construct(PdfGeneratorService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index(Request $request)
    {
        $invoices = QueryBuilder::for(Invoice::class)
            ->allowedFilters([
                AllowedFilter::scope('search'),
                AllowedFilter::exact('status', 'payment_status'),
                AllowedFilter::scope('patient_id', 'forPatient'),
                AllowedFilter::scope('doctor_id', 'forDoctor'),
                AllowedFilter::scope('from_date', 'issuedBetween'),
                AllowedFilter::scope('to_date', 'issuedBetween'),
                AllowedFilter::scope('paid'),
                AllowedFilter::scope('pending'),
                AllowedFilter::scope('overdue'),
                AllowedFilter::scope('partial'),
                AllowedFilter::scope('with_insurance', 'withInsurance'),
                AllowedFilter::scope('without_insurance', 'withoutInsurance'),
            ])
            ->allowedSorts([
                'invoice_number',
                'issue_date',
                'due_date',
                'total',
                'payment_status',
                'created_at',
            ])
            ->defaultSort('-created_at')
            ->with(['patient.user', 'doctor.user', 'appointment', 'insurance', 'payments'])
            ->paginate(15)
            ->withQueryString();

        // Calculate statistics
        $stats = [
            'total_revenue' => Invoice::sum('total') ?? 0,
            'pending_amount' => Invoice::whereIn('payment_status', ['pending', 'partial'])->sum('balance') ?? 0,
            'overdue_amount' => Invoice::query()->overdue()->sum('balance') ?? 0,
            'paid_this_month' => Invoice::query()->paidThisMonth()->sum('paid_amount') ?? 0,
        ];

        return Inertia::render('Admin/Invoices/Index', [
            'invoices' => $invoices,
            'stats' => $stats,
            'filters' => $request->only(['search', 'status', 'patient_id', 'doctor_id', 'from_date', 'to_date']),
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('Admin/Invoices/Create', [
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
            'appointments' => Appointment::with(['patient.user', 'doctor.user'])->get(),
            'insurances' => Insurance::all(),
            'appointmentId' => $request->appointment_id,
        ]);
    }

    public function store(StoreInvoiceRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $validated['created_by'] = auth()->id();
            $validated['paid_amount'] = 0;
            $validated['discount'] = $validated['discount'] ?? 0;

            $invoice = Invoice::create($validated);

            // Generate PDF
            $this->pdfService->generateInvoicePdf($invoice);

            DB::commit();

            return redirect()->route('admin.invoices.show', $invoice)
                ->with('success', 'Facture créée avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de la création: '.$e->getMessage()]);
        }
    }

    public function show(Invoice $invoice)
    {
        $invoice->load([
            'patient.user',
            'doctor.user',
            'appointment',
            'insurance',
            'payments.processedBy',
            'createdBy',
            'updatedBy',
        ]);

        return Inertia::render('Admin/Invoices/Show', [
            'invoice' => $invoice,
        ]);
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load(['patient.user', 'doctor.user', 'insurance']);

        return Inertia::render('Admin/Invoices/Edit', [
            'invoice' => $invoice,
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
            'appointments' => Appointment::with(['patient.user', 'doctor.user'])->get(),
            'insurances' => Insurance::all(),
        ]);
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $validated['updated_by'] = auth()->id();
            $validated['discount'] = $validated['discount'] ?? 0;

            $invoice->update($validated);

            // Regenerate PDF
            $this->pdfService->generateInvoicePdf($invoice);

            DB::commit();

            return redirect()->route('admin.invoices.show', $invoice)
                ->with('success', 'Facture mise à jour avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de la mise à jour: '.$e->getMessage()]);
        }
    }

    public function destroy(Invoice $invoice)
    {
        try {
            $invoice->delete();

            return redirect()->route('admin.invoices.index')
                ->with('success', 'Facture supprimée avec succès');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la suppression: '.$e->getMessage()]);
        }
    }

    public function recordPayment(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,credit_card,debit_card,bank_transfer,check,insurance,online,other',
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $invoice->recordPayment(
                $validated['amount'],
                $validated['payment_method'],
                [
                    'transaction_id' => $validated['transaction_id'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                ]
            );

            DB::commit();

            return back()->with('success', 'Paiement enregistré avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de l\'enregistrement: '.$e->getMessage()]);
        }
    }

    public function downloadPdf(Invoice $invoice)
    {
        if (! $invoice->pdf_path || ! Storage::disk('public')->exists($invoice->pdf_path)) {
            $this->pdfService->generateInvoicePdf($invoice);
        }

        return Storage::disk('public')->download($invoice->pdf_path, $invoice->invoice_number.'.pdf');
    }

    public function sendToInsurance(Invoice $invoice)
    {
        DB::beginTransaction();
        try {
            $invoice->update([
                'sent_to_insurance' => true,
                'insurance_sent_at' => now(),
            ]);

            DB::commit();

            // TODO: Implement actual insurance transmission logic
            return back()->with('success', 'Facture transmise à l\'assurance');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de la transmission: '.$e->getMessage()]);
        }
    }
}
