<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contribution extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'member_id', 'branch_id', 'type', 'amount', 'payment_method',
        'transaction_reference', 'contribution_date', 'recorded_by', 'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'contribution_date' => 'date',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function scopeBetweenDates($query, $from, $to)
    {
        return $query->whereBetween('contribution_date', [$from, $to]);
    }

    public function scopeOfType($query, ?string $type)
    {
        return $type ? $query->where('type', $type) : $query;
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'GH₵ ' . number_format((float) $this->amount, 2);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'momo' => 'MTN MoMo',
            'vodafone_cash' => 'Vodafone Cash',
            'airteltigo' => 'AirtelTigo Money',
            default => 'Cash',
        };
    }
}
