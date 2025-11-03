<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'evaluator_id',
        'evaluation_date',
        'period_covered',
        'scores',
        'strengths',
        'areas_for_improvement',
        'goals',
        'comments',
        'overall_rating',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'scores' => 'array',
        'overall_rating' => 'decimal:2',
    ];

    /**
     * Get the staff member being evaluated
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Get the evaluator (manager/supervisor)
     */
    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    /**
     * Scope: Recent evaluations
     */
    public function scopeRecent($query, int $months = 12)
    {
        return $query->where('evaluation_date', '>=', now()->subMonths($months));
    }

    /**
     * Scope: Filter by year
     */
    public function scopeYear($query, int $year)
    {
        return $query->whereYear('evaluation_date', $year);
    }

    /**
     * Scope: High performers (rating >= 4.0)
     */
    public function scopeHighPerformers($query)
    {
        return $query->where('overall_rating', '>=', 4.0);
    }

    /**
     * Scope: Needs improvement (rating < 3.0)
     */
    public function scopeNeedsImprovement($query)
    {
        return $query->where('overall_rating', '<', 3.0);
    }

    /**
     * Calculate average score from individual criteria scores
     */
    public function calculateOverallRating(): float
    {
        if (empty($this->scores) || ! is_array($this->scores)) {
            return 0;
        }

        $total = 0;
        $count = 0;

        foreach ($this->scores as $criterion => $score) {
            if (is_numeric($score)) {
                $total += $score;
                $count++;
            }
        }

        return $count > 0 ? round($total / $count, 2) : 0;
    }

    /**
     * Get score for a specific criterion
     */
    public function getScore(string $criterion): ?float
    {
        return $this->scores[$criterion] ?? null;
    }

    /**
     * Get performance level based on rating
     */
    public function getPerformanceLevelAttribute(): string
    {
        if ($this->overall_rating >= 4.5) {
            return 'Excellent';
        }

        if ($this->overall_rating >= 4.0) {
            return 'Très bien';
        }

        if ($this->overall_rating >= 3.0) {
            return 'Satisfaisant';
        }

        if ($this->overall_rating >= 2.0) {
            return 'À améliorer';
        }

        return 'Insuffisant';
    }

    /**
     * Check if evaluation is overdue for follow-up (6+ months old)
     */
    public function isOverdueForFollowUp(): bool
    {
        return $this->evaluation_date->addMonths(6) < now();
    }
}
