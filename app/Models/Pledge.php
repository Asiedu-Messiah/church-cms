<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pledge extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id', 'purpose', 'target_amount', 'amount_paid', 'due_date', 'status',
    ];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function getProgressPercentAttribute(): int
    {
        if ((float) $this->target_amount <= 0) {
            return 0;
        }

        return (int) min(100, round(((float) $this->amount_paid / (float) $this->target_amount) * 100));
    }

    public function getBalanceAttribute(): string
    {
        $balance = max(0, (float) $this->target_amount - (float) $this->amount_paid);

        return 'GH₵ ' . number_format($balance, 2);
    }
}
