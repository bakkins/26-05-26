<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsUser()
    {
        $user = User::factory()->create();
        return $this->actingAs($user);
    }

    public function test_can_list_books(): void
    {
        $this->actingAsUser();
        Book::factory(3)->create();

        $response = $this->getJson('/api/books');

        $response->assertOk()->assertJsonCount(3);
    }

    public function test_can_create_book(): void
    {
        $this->actingAsUser();
        $data = [
            'title' => 'Test Book',
            'isbn' => '978-3-16-148410-0',
            'available_copies' => 5,
        ];

        $response = $this->postJson('/api/books', $data);

        $response->assertCreated()->assertJsonFragment(['title' => 'Test Book']);
        $this->assertDatabaseHas('books', $data);
    }

    public function test_can_show_book(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create();

        $response = $this->getJson("/api/books/{$book->id}");

        $response->assertOk()->assertJsonFragment(['id' => $book->id]);
    }

    public function test_can_update_book(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create();

        $response = $this->putJson("/api/books/{$book->id}", ['title' => 'Updated Title']);

        $response->assertOk()->assertJsonFragment(['title' => 'Updated Title']);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'title' => 'Updated Title']);
    }

    public function test_can_delete_book(): void
    {
        $this->actingAsUser();
        $book = Book::factory()->create();

        $response = $this->deleteJson("/api/books/{$book->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_requires_authentication(): void
    {
        $response = $this->getJson('/api/books');

        $response->assertStatus(401);
    }
}
