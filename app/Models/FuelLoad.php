<?php

namespace App\Models;

use App\Enums\FuelType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelLoad extends Model
{
    protected function casts(): array
    {
        return [
            'fuel_type' => FuelType::class,
            'quantity' => 'decimal:2',
            'cost_per_liter' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'loaded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPetrol(): bool
    {
        return $this->fuel_type === FuelType::Petrol;
    }

    public function isDiesel(): bool
    {
        return $this->fuel_type === FuelType::Diesel;
    }
}
