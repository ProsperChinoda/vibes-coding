<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    protected $fillable = [
        'member_id',
        'book_copy_id',
        'checkout_date',
        'due_date',
        'return_date',
    ];

    protected $casts = [
        'checkout_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function bookCopy(): BelongsTo
    {
        return $this->belongsTo(BookCopy::class);
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }

    public function isActive(): bool
    {
        return is_null($this->return_date);
    }

    public function isOverdue(): bool
    {
        if (!$this->isActive()) {
            return false;
        }
        return today() > $this->due_date;
    }

    public function daysOverdue(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        return today()->diffInDays($this->due_date);
    }
}
