<?php

namespace Tests\Feature;

use App\Models\Reader;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReaderControllerTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsUser()
    {
        $user = User::factory()->create();
        return $this->actingAs($user);
    }

    public function test_can_list_readers(): void
    {
        $this->actingAsUser();
        Reader::factory(3)->create();

        $response = $this->getJson('/api/readers');

        $response->assertOk()->assertJsonCount(3);
    }

    public function test_can_create_reader(): void
    {
        $this->actingAsUser();
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];

        $response = $this->postJson('/api/readers', $data);

        $response->assertCreated()->assertJsonFragment(['name' => 'John Doe']);
        $this->assertDatabaseHas('readers', $data);
    }

    public function test_can_show_reader(): void
    {
        $this->actingAsUser();
        $reader = Reader::factory()->create();

        $response = $this->getJson("/api/readers/{$reader->id}");

        $response->assertOk()->assertJsonFragment(['id' => $reader->id]);
    }

    public function test_can_update_reader(): void
    {
        $this->actingAsUser();
        $reader = Reader::factory()->create();

        $response = $this->putJson("/api/readers/{$reader->id}", ['name' => 'Jane Doe']);

        $response->assertOk()->assertJsonFragment(['name' => 'Jane Doe']);
    }

    public function test_can_delete_reader(): void
    {
        $this->actingAsUser();
        $reader = Reader::factory()->create();

        $response = $this->deleteJson("/api/readers/{$reader->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('readers', ['id' => $reader->id]);
    }

    public function test_requires_authentication(): void
    {
        $response = $this->getJson('/api/readers');

        $response->assertStatus(401);
    }
}
