<?php

namespace App\Models;

use Database\Factories\BorrowingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['book_id', 'reader_id', 'borrowed_at', 'returned_at'])]
class Borrowing extends Model
{
    /** @use HasFactory<BorrowingFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'returned_at' => 'date',
        ];
    }

    /** @return BelongsTo<Book, Borrowing> */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /** @return BelongsTo<Reader, Borrowing> */
    public function reader(): BelongsTo
    {
        return $this->belongsTo(Reader::class);
    }
}
