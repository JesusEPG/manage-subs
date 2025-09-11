<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CreditSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'total_credits',
        'used_credits',
        'remaining_credits',
        'credit_cost',
        'purchase_date',
        'expiry_date',
        'status',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'service_id' => 'integer',
        'total_credits' => 'integer',
        'used_credits' => 'integer',
        'remaining_credits' => 'integer',
        'credit_cost' => 'decimal:4',
        'purchase_date' => 'date',
        'expiry_date' => 'date',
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
        return $this->status === 'active' && $this->remaining_credits > 0 && 
               (!$this->expiry_date || $this->expiry_date->isFuture());
    }

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function isExhausted(): bool
    {
        return $this->remaining_credits <= 0;
    }

    public function useCredits(int $amount): bool
    {
        if ($this->remaining_credits >= $amount) {
            $this->used_credits += $amount;
            $this->remaining_credits -= $amount;
            $this->save();
            return true;
        }
        return false;
    }
}
