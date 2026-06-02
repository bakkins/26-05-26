<?php

namespace App\Models;

use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable(['title', 'isbn', 'available_copies'])]
class Book extends Model
{
    /** @use HasFactory<BookFactory> */
    use HasFactory;

    /** @return HasMany<Borrowing> */
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    /** @return MorphMany<Comment> */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
