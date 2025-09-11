<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'provider',
        'contact_info',
        'notes',
        'type',
        'status',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'category_id' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function creditSubscriptions(): HasMany
    {
        return $this->hasMany(CreditSubscription::class);
    }

    public function timeSubscriptions(): HasMany
    {
        return $this->hasMany(TimeSubscription::class);
    }

    public function usageLogs(): HasMany
    {
        return $this->hasMany(UsageLog::class);
    }

    public function isCreditBased(): bool
    {
        return $this->type === 'credit_based';
    }

    public function isTimeBased(): bool
    {
        return $this->type === 'time_based';
    }

    public function isPaymentBased(): bool
    {
        return $this->type === 'payment_based';
    }
}
