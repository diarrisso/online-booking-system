<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecurringInvoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'recurring_number',
        'patient_id',
        'doctor_id',
        'frequency',
        'interval',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount',
        'total',
        'insurance_id',
        'insurance_coverage',
        'patient_responsibility',
        'description',
        'notes',
        'start_date',
        'end_date',
        'next_generation_date',
        'last_generated_at',
        'status',
        'max_occurrences',
        'generated_count',
        'auto_send_email',
        'auto_send_sms',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'insurance_coverage' => 'decimal:2',
        'patient_responsibility' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'next_generation_date' => 'date',
        'last_generated_at' => 'date',
        'auto_send_email' => 'boolean',
        'auto_send_sms' => 'boolean',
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

    public function insurance(): BelongsTo
    {
        return $this->belongsTo(Insurance::class);
    }

    public function generatedInvoices(): BelongsToMany
    {
        return $this->belongsToMany(Invoice::class, 'recurring_invoice_generated')
            ->withPivot('generation_date')
            ->withTimestamps();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Boot
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($recurring) {
            // Générer numéro unique
            if (empty($recurring->recurring_number)) {
                $recurring->recurring_number = 'REC-'.date('Y').'-'.str_pad(static::count() + 1, 6, '0', STR_PAD_LEFT);
            }

            // Calculer les montants
            $recurring->calculateAmounts();

            // Définir la date de prochaine génération si non définie
            if (empty($recurring->next_generation_date)) {
                $recurring->next_generation_date = $recurring->start_date;
            }
        });

        static::updating(function ($recurring) {
            $recurring->calculateAmounts();
        });
    }

    // Calculer tous les montants
    public function calculateAmounts()
    {
        // Calculer TVA
        $this->tax_amount = ($this->subtotal - $this->discount) * ($this->tax_rate / 100);

        // Calculer total
        $this->total = $this->subtotal - $this->discount + $this->tax_amount;

        // Calculer part patient si assurance
        if ($this->insurance_id && $this->insurance_coverage > 0) {
            $this->patient_responsibility = $this->total - $this->insurance_coverage;
        } else {
            $this->patient_responsibility = $this->total;
        }
    }

    // Vérifier si la facture récurrente doit générer une nouvelle facture
    public function shouldGenerate(): bool
    {
        // Vérifier statut
        if ($this->status !== 'active') {
            return false;
        }

        // Vérifier date de génération
        if ($this->next_generation_date > now()) {
            return false;
        }

        // Vérifier date de fin
        if ($this->end_date && $this->end_date < now()) {
            $this->update(['status' => 'completed']);

            return false;
        }

        // Vérifier nombre max d'occurrences
        if ($this->max_occurrences && $this->generated_count >= $this->max_occurrences) {
            $this->update(['status' => 'completed']);

            return false;
        }

        return true;
    }

    // Générer la prochaine facture
    public function generateInvoice(): ?Invoice
    {
        if (! $this->shouldGenerate()) {
            return null;
        }

        // Créer la facture
        $invoice = Invoice::create([
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id,
            'subtotal' => $this->subtotal,
            'tax_rate' => $this->tax_rate,
            'discount' => $this->discount,
            'insurance_id' => $this->insurance_id,
            'insurance_coverage' => $this->insurance_coverage,
            'issue_date' => now(),
            'due_date' => now()->addDays(30),
            'notes' => $this->notes."\n\n(Facture récurrente: ".$this->recurring_number.')',
            'created_by' => $this->created_by,
        ]);

        // Lier la facture à la facture récurrente
        $this->generatedInvoices()->attach($invoice->id, [
            'generation_date' => now(),
        ]);

        // Mettre à jour le compteur et les dates
        $this->increment('generated_count');
        $this->update([
            'last_generated_at' => now(),
            'next_generation_date' => $this->calculateNextGenerationDate(),
        ]);

        // Envoyer notifications si configuré
        if ($this->auto_send_email || $this->auto_send_sms) {
            // TODO: Envoyer les notifications
        }

        return $invoice;
    }

    // Calculer la prochaine date de génération
    public function calculateNextGenerationDate(): Carbon
    {
        $current = $this->next_generation_date ?? now();

        return match ($this->frequency) {
            'daily' => $current->copy()->addDays($this->interval),
            'weekly' => $current->copy()->addWeeks($this->interval),
            'biweekly' => $current->copy()->addWeeks($this->interval * 2),
            'monthly' => $current->copy()->addMonths($this->interval),
            'quarterly' => $current->copy()->addMonths($this->interval * 3),
            'yearly' => $current->copy()->addYears($this->interval),
            default => $current->copy()->addMonths($this->interval),
        };
    }

    // Mettre en pause
    public function pause(): void
    {
        $this->update(['status' => 'paused']);
    }

    // Reprendre
    public function resume(): void
    {
        $this->update(['status' => 'active']);
    }

    // Annuler
    public function cancel(): void
    {
        $this->update(['status' => 'cancelled']);
    }

    // Vérifier si actif
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    // Obtenir le nombre de factures restantes à générer
    public function remainingOccurrences(): ?int
    {
        if (! $this->max_occurrences) {
            return null;
        }

        return max(0, $this->max_occurrences - $this->generated_count);
    }
}
