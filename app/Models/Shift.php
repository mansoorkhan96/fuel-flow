<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected function casts(): array
    {
        return [
            'shift_date' => 'date',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'opening_cash' => 'decimal:2',
            'closing_cash' => 'decimal:2',
            'total_sales' => 'decimal:2',
            'cash_collected' => 'decimal:2',
            'petrol_opening_reading' => 'decimal:2',
            'petrol_closing_reading' => 'decimal:2',
            'petrol_rate_per_liter' => 'decimal:2',
            'diesel_opening_reading' => 'decimal:2',
            'diesel_closing_reading' => 'decimal:2',
            'diesel_rate_per_liter' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getPetrolSoldAttribute(): float
    {
        if ($this->petrol_closing_reading && $this->petrol_opening_reading) {
            return $this->petrol_closing_reading - $this->petrol_opening_reading;
        }

        return 0;
    }

    public function getDieselSoldAttribute(): float
    {
        if ($this->diesel_closing_reading && $this->diesel_opening_reading) {
            return $this->diesel_closing_reading - $this->diesel_opening_reading;
        }

        return 0;
    }

    public function getPetrolRevenueAttribute(): float
    {
        return $this->petrol_sold * $this->petrol_rate_per_liter;
    }

    public function getDieselRevenueAttribute(): float
    {
        return $this->diesel_sold * $this->diesel_rate_per_liter;
    }

    public function getTotalRevenueAttribute(): float
    {
        return $this->petrol_revenue + $this->diesel_revenue;
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function loanPayments(): HasMany
    {
        return $this->hasMany(LoanPayment::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
