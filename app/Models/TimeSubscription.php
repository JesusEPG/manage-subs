<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimeSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'start_date',
        'end_date',
        'billing_cycle',
        'auto_renew',
        'status',
        'cost_per_cycle',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'service_id' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'auto_renew' => 'boolean',
        'cost_per_cycle' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function usageLogs(): HasMany
    {
        return $this->hasMany(UsageLog::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && 
               $this->start_date->isPast() && 
               $this->end_date->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->end_date->isPast();
    }

    public function daysRemaining(): int
    {
        return max(0, now()->diffInDays($this->end_date, false));
    }

    public function shouldAutoRenew(): bool
    {
        return $this->auto_renew && $this->isExpired();
    }
}
