<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'balance',
        'currency',
        'account_number',
        'bank_name',
        'is_active',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get all transactions for this account.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get formatted balance with currency.
     */
    public function getFormattedBalanceAttribute(): string
    {
        return number_format($this->balance, 2) . ' ' . $this->currency;
    }

    /**
     * Calculate total income for this account.
     */
    public function getTotalIncomeAttribute(): float
    {
        return $this->transactions()->where('type', 'credit')->sum('amount');
    }

    /**
     * Calculate total expenses for this account.
     */
    public function getTotalExpenseAttribute(): float
    {
        return $this->transactions()->where('type', 'debit')->sum('amount');
    }
}
