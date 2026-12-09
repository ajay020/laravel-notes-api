<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

use function Pest\Laravel\assertDatabaseHas;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_their_notes(): void
    {
        // Create a new user instance using Laravel's model factory.
        // This user will be used to simulate an authenticated session for testing purposes.
        $user = User::factory()->create();

        // This line simulates an authenticated user by using Laravel Sanctum's actingAs method. 
        // It allows you to perform actions as if you were logged in as the specified user.
        Sanctum::actingAs($user);

        $user->notes()->create([
            'title' => 'Learning Laravel Testing',
            'content' => 'This is my first feature test.',
        ]);

        // This sends a simulated HTTP GET request to your Notes API endpoint and expects a JSON response.
        // The response is then stored in the $response variable for further assertions.
        $response = $this->getJson('/api/notes');

        // 
        $response->assertOk();

        $response->assertJsonCount(1, 'data');

        $response->assertJsonPath(
            'data.0.title',
            'Learning Laravel Testing'
        );
    }

    public function test_user_can_view_only_his_notes(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Sanctum::actingAs($userA);

        $userA->notes()->create([
            'title' => 'User A Note',
            'content' => 'User A content.',
        ]);

        $userB->notes()->create([
            'title' => 'User B Note',
            'content' => 'User B content.',
        ]);

        $response = $this->getJson('/api/notes');

        $response->assertOk();

        $response->assertJsonCount(1, 'data');

        $response->assertJsonPath(
            'data.0.title',
            'User A Note'
        );

        $response->assertJsonMissing([
            'title' => 'User B Note',
        ]);
    }

    public function test_unauthenticated_user_cannot_view_notes(): void
    {
        $response = $this->getJson('/api/notes');

        $response->assertUnauthorized();
    }

    public function test_authenticated_user_can_creaete_a_note(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/notes', [
            'title' => 'My First API Test',
            'content' => 'Testing note creation.',
        ]);

        $response->assertCreated();


        $response->assertJsonPath(
            'data.title',
            'My First API Test'
        );

        $this->assertDatabaseHas('notes', [
            'title' => 'My First API Test',
            'user_id' => $user->id,
        ]);
    }

    public function test_note_creation_fails_without_title(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/notes', [
            'content' => 'Testing note creation.',
        ]);

        $response->assertUnprocessable();

        $response->assertJsonPath(
            'errors.title.0',
            'Please provide a title for your note.'
        );

        $this->assertDatabaseMissing('notes', [
            'content' => 'Testing note creation.'
        ]);
    }

    public function test_note_creation_fails_without_content(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/notes', [
            'title' => 'My First API Test',
        ]);

        $response->assertUnprocessable();

        $response->assertJsonPath(
            'errors.content.0',
            'Your note cannot be empty.'
        );

        $this->assertDatabaseMissing('notes', [
            'title' => 'My First API Test',
        ]);
    }

    public function test_user_cannot_view_another_users_note(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Sanctum::actingAs($userB);

        $note = $userA->notes()->create([
            'title' => 'User A Note',
            'content' => 'User A content.',
        ]);

        $response = $this->getJson("/api/notes/{$note->id}");
        $response->assertForbidden();
    }

    public function test_api_returns_404_for_nonexistent_note(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->getJson("/api/notes/9999");

        $response->assertNotFound();
    }

    public function test_user_can_update_their_own_note(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $note = $user->notes()->create([
            'title' => 'Old Title',
            'content' => 'content.',
        ]);

        $response = $this->patchJson("/api/notes/{$note->id}", [
            'title' => 'Updated Title',
        ]);

        $response->assertOk();

        $response->assertJsonPath("data.title", 'Updated Title');

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_user_cannot_update_another_users_note(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Sanctum::actingAs($userB);

        $note = $userA->notes()->create([
            'title' => 'Old Title',
            'content' => 'content'
        ]);

        $response = $this->patchJson("/api/notes/{$note->id}", [
            'title' => 'Updated Title',
        ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Old Title'
        ]);
    }

    public function test_user_can_delete_their_own_note(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $note = $user->notes()->create([
            'title' => "my title",
            'content' => 'my content'
        ]);

        $response =  $this->deleteJson("/api/notes/{$note->id}");

        $response->assertOk();

        $this->assertDatabaseMissing('notes', [
            'id' => $note->id,
            'title' => 'my title'
        ]);
    }

    public function test_user_cannot_delete_another_users_note(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Sanctum::actingAs($userB);

        $note = $userA->notes()->create([
            'title' => 'User A Note',
            'content' => 'User A content.',
        ]);

        $response = $this->deleteJson("/api/notes/{$note->id}");

        $response->assertForbidden();

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => $note->title
        ]);
    }
}
