<?php

namespace App\Models;

use App\Enums\FuelType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected function casts(): array
    {
        return [
            'fuel_type' => FuelType::class,
            'liters_given' => 'decimal:2',
            'rate_per_liter' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'balance' => 'decimal:2',
            'loan_date' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function isPetrol(): bool
    {
        return $this->fuel_type === FuelType::Petrol;
    }

    public function isDiesel(): bool
    {
        return $this->fuel_type === FuelType::Diesel;
    }

    public function payments(): HasMany
    {
        return $this->hasMany(LoanPayment::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPartiallyPaid(): bool
    {
        return $this->status === 'partial';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function updateStatus(): void
    {
        if ($this->amount_paid >= $this->total_amount) {
            $this->status = 'paid';
            $this->balance = 0;
        } elseif ($this->amount_paid > 0) {
            $this->status = 'partial';
            $this->balance = $this->total_amount - $this->amount_paid;
        } else {
            $this->status = 'pending';
            $this->balance = $this->total_amount;
        }
    }
}
