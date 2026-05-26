<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Reader;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Book::factory(10)->create();
        Reader::factory(5)->create();

        $books = Book::all();
        $readers = Reader::all();

        foreach (range(1, 8) as $i) {
            Borrowing::factory()->create([
                'book_id' => $books->random()->id,
                'reader_id' => $readers->random()->id,
            ]);
        }
    }
}
