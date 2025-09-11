<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsageLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'credit_subscription_id',
        'time_subscription_id',
        'usage_type',
        'credits_used',
        'time_used_minutes',
        'cost',
        'description',
        'usage_date',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'service_id' => 'integer',
        'credit_subscription_id' => 'integer',
        'time_subscription_id' => 'integer',
        'credits_used' => 'integer',
        'time_used_minutes' => 'integer',
        'cost' => 'decimal:4',
        'usage_date' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function creditSubscription(): BelongsTo
    {
        return $this->belongsTo(CreditSubscription::class);
    }

    public function timeSubscription(): BelongsTo
    {
        return $this->belongsTo(TimeSubscription::class);
    }

    public function isCreditUsage(): bool
    {
        return $this->usage_type === 'credit';
    }

    public function isTimeUsage(): bool
    {
        return $this->usage_type === 'time';
    }
}
