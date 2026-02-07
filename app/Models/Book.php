<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'isbn',
        'title',
        'author',
        'publisher',
        'publication_year',
        'genre',
    ];

    public function copies(): HasMany
    {
        return $this->hasMany(BookCopy::class);
    }

    public function canDelete(): bool
    {
        return !$this->copies()->exists();
    }
}
