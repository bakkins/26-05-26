<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BookLogTriggerTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsUser()
    {
        $user = User::factory()->create();
        return $this->actingAs($user);
    }

    public function test_trigger_logs_change_when_updating_through_app(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create(['available_copies' => 5]);

        $this->putJson("/api/books/{$book->id}", ['available_copies' => 3]);

        $this->assertDatabaseHas('book_logs', [
            'book_id' => $book->id,
            'old_copies' => 5,
            'new_copies' => 3,
        ]);
    }

    public function test_trigger_logs_change_when_borrowing_through_app(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create(['available_copies' => 5]);
        $reader = \App\Models\Reader::factory()->create();

        $this->postJson('/api/borrowings/borrow', [
            'book_id' => $book->id,
            'reader_id' => $reader->id,
        ]);

        $this->assertDatabaseHas('book_logs', [
            'book_id' => $book->id,
            'old_copies' => 5,
            'new_copies' => 4,
        ]);
    }

    public function test_trigger_logs_change_when_returning_through_app(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create(['available_copies' => 1]);
        $reader = \App\Models\Reader::factory()->create();

        $this->postJson('/api/borrowings/borrow', [
            'book_id' => $book->id,
            'reader_id' => $reader->id,
        ]);
        $borrowingId = \App\Models\Borrowing::first()->id;

        $this->putJson("/api/borrowings/{$borrowingId}/return");

        $this->assertDatabaseHas('book_logs', [
            'book_id' => $book->id,
            'old_copies' => 0,
            'new_copies' => 1,
        ]);
    }

    public function test_trigger_fires_when_updating_via_direct_sql(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create(['available_copies' => 10]);

        DB::statement('UPDATE books SET available_copies = 7 WHERE id = ?', [$book->id]);

        $this->assertDatabaseHas('book_logs', [
            'book_id' => $book->id,
            'old_copies' => 10,
            'new_copies' => 7,
        ]);
    }

    public function test_logs_can_be_viewed_via_api(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create(['available_copies' => 5]);
        $this->putJson("/api/books/{$book->id}", ['available_copies' => 2]);

        $response = $this->getJson('/api/book-logs');

        $response->assertOk()->assertJsonCount(1);
        $response->assertJsonFragment([
            'old_copies' => 5,
            'new_copies' => 2,
        ]);
    }
}
