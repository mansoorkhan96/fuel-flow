<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyReconciliation extends Model
{
    protected function casts(): array
    {
        return [
            'reconciliation_date' => 'date',
            'total_cash_collected' => 'decimal:2',
            'total_sales' => 'decimal:2',
            'cash_withdrawn_by_owner' => 'decimal:2',
            'expenses' => 'decimal:2',
            'cash_balance' => 'decimal:2',
            'variance' => 'decimal:2',
            'fuel_stock_levels' => 'array',
        ];
    }

    public function reconciledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }

    public function hasVariance(): bool
    {
        return abs($this->variance) > 0;
    }

    public function isShort(): bool
    {
        return $this->variance < 0;
    }

    public function isOver(): bool
    {
        return $this->variance > 0;
    }
}
