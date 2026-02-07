<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'membership_date',
        'status',
    ];

    protected $casts = [
        'membership_date' => 'date',
    ];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function canInactivate(): bool
    {
        // Check if member has active loans
        $hasActiveLoan = $this->loans()->whereNull('return_date')->exists();
        
        // Check if member has unpaid fines
        $hasUnpaidFine = $this->loans()
            ->whereHas('fine', function ($query) {
                $query->where('status', 'Unpaid');
            })
            ->exists();
        
        return !$hasActiveLoan && !$hasUnpaidFine;
    }
}
