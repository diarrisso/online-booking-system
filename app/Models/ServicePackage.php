<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicePackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'package_code', 'package_name', 'description', 'package_type',
        'total_price', 'vat_rate', 'price_with_vat', 'discount_percentage',
        'validity_days', 'included_services', 'is_active',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'vat_rate' => 'decimal:2',
        'price_with_vat' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'validity_days' => 'integer',
        'included_services' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            if ($model->isDirty('total_price') || $model->isDirty('vat_rate')) {
                $model->price_with_vat = round($model->total_price * (1 + $model->vat_rate / 100), 2);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
