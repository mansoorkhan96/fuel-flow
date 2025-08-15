<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function pendingLoans(): HasMany
    {
        return $this->loans()->where('status', '!=', 'paid');
    }

    public function hasOutstandingLoans(): bool
    {
        return $this->pendingLoans()->exists();
    }
}
