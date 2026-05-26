<?php

namespace App\Models;

use Database\Factories\ReaderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email'])]
class Reader extends Model
{
    /** @use HasFactory<ReaderFactory> */
    use HasFactory;

    /** @return HasMany<Borrowing> */
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }
}
