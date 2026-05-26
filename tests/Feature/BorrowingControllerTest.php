<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Reader;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingControllerTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsUser()
    {
        $user = User::factory()->create();
        return $this->actingAs($user);
    }

    public function test_can_list_borrowings(): void
    {
        $this->actingAsUser();
        Borrowing::factory(3)->create();

        $response = $this->getJson('/api/borrowings');

        $response->assertOk()->assertJsonCount(3);
    }

    public function test_can_show_borrowing(): void
    {
        $this->actingAsUser();
        $borrowing = Borrowing::factory()->create();

        $response = $this->getJson("/api/borrowings/{$borrowing->id}");

        $response->assertOk()->assertJsonFragment(['id' => $borrowing->id]);
    }

    public function test_can_update_borrowing(): void
    {
        $this->actingAsUser();
        $borrowing = Borrowing::factory()->create();

        $response = $this->putJson("/api/borrowings/{$borrowing->id}", [
            'returned_at' => '2026-06-01',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('borrowings', ['id' => $borrowing->id, 'returned_at' => '2026-06-01 00:00:00']);
    }

    public function test_can_delete_borrowing(): void
    {
        $this->actingAsUser();
        $borrowing = Borrowing::factory()->create();

        $response = $this->deleteJson("/api/borrowings/{$borrowing->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('borrowings', ['id' => $borrowing->id]);
    }

    public function test_borrow_decreases_available_copies(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create(['available_copies' => 3]);
        $reader = Reader::factory()->create();

        $response = $this->postJson('/api/borrowings/borrow', [
            'book_id' => $book->id,
            'reader_id' => $reader->id,
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('books', ['id' => $book->id, 'available_copies' => 2]);
        $this->assertDatabaseHas('borrowings', [
            'book_id' => $book->id,
            'reader_id' => $reader->id,
        ]);
    }

    public function test_borrow_fails_when_no_copies_available(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create(['available_copies' => 0]);
        $reader = Reader::factory()->create();

        $response = $this->postJson('/api/borrowings/borrow', [
            'book_id' => $book->id,
            'reader_id' => $reader->id,
        ]);

        $response->assertStatus(409);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'available_copies' => 0]);
    }

    public function test_concurrent_borrow_prevents_double_borrowing(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create(['available_copies' => 1]);
        $reader1 = Reader::factory()->create();
        $reader2 = Reader::factory()->create();

        $response1 = $this->postJson('/api/borrowings/borrow', [
            'book_id' => $book->id,
            'reader_id' => $reader1->id,
        ]);

        $response2 = $this->postJson('/api/borrowings/borrow', [
            'book_id' => $book->id,
            'reader_id' => $reader2->id,
        ]);

        $response1->assertCreated();
        $response2->assertStatus(409);

        $this->assertDatabaseHas('books', ['id' => $book->id, 'available_copies' => 0]);
        $this->assertDatabaseCount('borrowings', 1);
    }

    public function test_return_book_increases_available_copies(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create(['available_copies' => 0]);
        $reader = Reader::factory()->create();
        $borrowing = Borrowing::factory()->create([
            'book_id' => $book->id,
            'reader_id' => $reader->id,
            'borrowed_at' => '2026-05-01',
            'returned_at' => null,
        ]);

        $response = $this->putJson("/api/borrowings/{$borrowing->id}/return");

        $response->assertOk();
        $this->assertDatabaseHas('books', ['id' => $book->id, 'available_copies' => 1]);
        $this->assertDatabaseMissing('borrowings', [
            'id' => $borrowing->id,
            'returned_at' => null,
        ]);
    }

    public function test_requires_authentication(): void
    {
        $response = $this->getJson('/api/borrowings');

        $response->assertStatus(401);
    }
}
