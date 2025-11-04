<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'pricing_plan_id',
        'price_paid',
        'currency',
        'payment_status',
        'payment_method',
        'transaction_id',
        'enrolled_at',
        'completed_at',
        'progress_percentage',
        'is_active',
    ];

    protected $casts = [
        'payment_status' => PaymentStatus::class,
        'is_active' => 'boolean',
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

    public function pricingPlan(): BelongsTo
    {
        return $this->belongsTo(PricingPlan::class, 'pricing_plan_id', 'id');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(Progress::class, 'enrollment_id');
    }
}
