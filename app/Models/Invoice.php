<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'patient_id',
        'appointment_id',
        'doctor_id',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount',
        'discount_code',
        'discount_amount',
        'total',
        'payment_status',
        'paid_amount',
        'balance',
        'issue_date',
        'due_date',
        'paid_date',
        'insurance_id',
        'insurance_coverage',
        'patient_responsibility',
        'sent_to_insurance',
        'insurance_sent_at',
        'currency',
        'payment_terms_days',
        'metadata',
        'notes',
        'pdf_path',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance' => 'decimal:2',
        'insurance_coverage' => 'decimal:2',
        'patient_responsibility' => 'decimal:2',
        'issue_date' => 'date',
        'due_date' => 'date',
        'paid_date' => 'date',
        'sent_to_insurance' => 'boolean',
        'insurance_sent_at' => 'datetime',
        'payment_terms_days' => 'integer',
        'metadata' => 'array',
    ];

    // Relations
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function insurance(): BelongsTo
    {
        return $this->belongsTo(Insurance::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function recurringInvoices(): BelongsToMany
    {
        return $this->belongsToMany(RecurringInvoice::class, 'recurring_invoice_generated')
            ->withPivot('generation_date')
            ->withTimestamps();
    }

    // Boot
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            // Générer numéro de facture unique
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = 'INV-'.date('Y').'-'.str_pad(static::count() + 1, 6, '0', STR_PAD_LEFT);
            }

            // Calculer les montants
            $invoice->calculateAmounts();
        });

        static::updating(function ($invoice) {
            $invoice->calculateAmounts();
        });
    }

    // Calculer tous les montants
    public function calculateAmounts()
    {
        // Calculer TVA
        $this->tax_amount = ($this->subtotal - $this->discount) * ($this->tax_rate / 100);

        // Calculer total
        $this->total = $this->subtotal - $this->discount + $this->tax_amount;

        // Calculer balance (reste à payer)
        $this->balance = $this->total - $this->paid_amount;

        // Calculer part patient si assurance
        if ($this->insurance_id && $this->insurance_coverage > 0) {
            $this->patient_responsibility = $this->total - $this->insurance_coverage;
        } else {
            $this->patient_responsibility = $this->total;
        }

        // Mettre à jour statut paiement
        $this->updatePaymentStatus();
    }

    // Mettre à jour statut paiement
    public function updatePaymentStatus()
    {
        if ($this->paid_amount == 0) {
            $this->payment_status = 'pending';
        } elseif ($this->paid_amount < $this->total) {
            $this->payment_status = 'partial';
        } elseif ($this->paid_amount >= $this->total) {
            $this->payment_status = 'paid';
            if (! $this->paid_date) {
                $this->paid_date = now();
            }
        }

        // Vérifier si en retard
        if ($this->payment_status != 'paid' && $this->due_date < now()) {
            $this->payment_status = 'overdue';
        }
    }

    // Vérifier si facture est payée
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    // Vérifier si en retard
    public function isOverdue(): bool
    {
        return $this->payment_status === 'overdue' ||
               (! $this->isPaid() && $this->due_date < now());
    }

    // Enregistrer un paiement
    public function recordPayment(float $amount, string $method, array $details = [])
    {
        $payment = $this->payments()->create([
            'payment_reference' => 'PAY-'.strtoupper(Str::random(10)),
            'amount' => $amount,
            'payment_method' => $method,
            'payment_date' => now(),
            'status' => 'completed',
            'processed_by' => auth()->id(),
            ...$details,
        ]);

        $this->paid_amount += $amount;
        $this->calculateAmounts();
        $this->save();

        return $payment;
    }

    // ============================================================================
    // SCOPES - Spatie Query Builder Support
    // ============================================================================

    /**
     * Filter invoices by payment status (paid, pending, partial, overdue)
     */
    #[Scope]
    public function status(Builder $query, string $status): Builder
    {
        return $query->where('payment_status', $status);
    }

    /**
     * Filter invoices that are fully paid
     */
    #[Scope]
    public function paid(Builder $query): Builder
    {
        return $query->where('payment_status', 'paid');
    }

    /**
     * Filter invoices that are pending payment
     */
    #[Scope]
    public function pending(Builder $query): Builder
    {
        return $query->where('payment_status', 'pending');
    }

    /**
     * Filter invoices that are overdue
     */
    #[Scope]
    public function overdue(Builder $query): Builder
    {
        return $query->where('payment_status', 'overdue')
            ->orWhere(function ($q) {
                $q->whereNotIn('payment_status', ['paid'])
                    ->where('due_date', '<', now());
            });
    }

    /**
     * Filter invoices with partial payment
     */
    #[Scope]
    public function partial(Builder $query): Builder
    {
        return $query->where('payment_status', 'partial');
    }

    /**
     * Filter invoices for a specific patient
     */
    #[Scope]
    public function forPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Filter invoices for a specific doctor
     */
    #[Scope]
    public function forDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }

    /**
     * Filter invoices issued this month
     */
    #[Scope]
    public function thisMonth(Builder $query): Builder
    {
        return $query->whereMonth('issue_date', now()->month)
            ->whereYear('issue_date', now()->year);
    }

    /**
     * Filter invoices paid this month
     */
    #[Scope]
    public function paidThisMonth(Builder $query): Builder
    {
        return $query->where('payment_status', 'paid')
            ->whereMonth('paid_date', now()->month)
            ->whereYear('paid_date', now()->year);
    }

    /**
     * Filter invoices by date range
     */
    #[Scope]
    public function issuedBetween(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('issue_date', [$startDate, $endDate]);
    }

    /**
     * Filter invoices due between dates
     */
    #[Scope]
    public function dueBetween(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('due_date', [$startDate, $endDate]);
    }

    /**
     * Filter invoices with total amount between min and max
     */
    #[Scope]
    public function amountBetween(Builder $query, float $min, float $max): Builder
    {
        return $query->whereBetween('total', [$min, $max]);
    }

    /**
     * Search invoices by invoice number or patient name
     */
    #[Scope]
    public function search(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('invoice_number', 'like', "%{$search}%")
                ->orWhereHas('patient.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        });
    }

    /**
     * Filter invoices sent to insurance
     */
    #[Scope]
    public function sentToInsurance(Builder $query): Builder
    {
        return $query->where('sent_to_insurance', 1);
    }

    /**
     * Filter invoices not yet sent to insurance
     */
    #[Scope]
    public function notSentToInsurance(Builder $query): Builder
    {
        return $query->where('sent_to_insurance', 0);
    }

    /**
     * Filter invoices with insurance coverage
     */
    #[Scope]
    public function withInsurance(Builder $query): Builder
    {
        return $query->whereNotNull('insurance_id');
    }

    /**
     * Filter invoices without insurance coverage
     */
    #[Scope]
    public function withoutInsurance(Builder $query): Builder
    {
        return $query->whereNull('insurance_id');
    }
}
