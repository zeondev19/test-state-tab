<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'color',
        'icon',
    ];

    /**
     * Get all transactions for this category.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get total amount spent/earned in this category.
     */
    public function getTotalAmountAttribute(): float
    {
        return $this->transactions()->sum('amount');
    }

    /**
     * Get transaction count for this category.
     */
    public function getTransactionCountAttribute(): int
    {
        return $this->transactions()->count();
    }
}
