<?php

namespace App\Models;

use App\Enums\PricingPlanType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'name',
        'type',
        'price',
        'discount_price',
        'currency',
        'is_active',
        'valid_from',
        'valid_until',
    ];

    protected $casts = [
        'type' => PricingPlanType::class,
        'is_active' => 'boolean',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'id', 'course_id');
    }
}
