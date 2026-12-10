<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_receive_api_token(): void
    {
        $user = User::factory()->create([
            'name' => 'Ajay',
            'email' => 'ajay@gmail.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertOk();

        $response->assertJsonStructure([
            'token',
        ]);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'tokenable_type' => User::class,
        ]);

        $token = $response->json('token');

        $this->withToken($token)
            ->getJson('/api/notes')
            ->assertOk();
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Ajay',
            'email' => 'ajay@gmail.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'pass',
        ]);

        $response->assertUnauthorized();


        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'tokenable_type' => User::class,
        ]);
    }

    public function test_user_can_logout_and_revoke_current_token(): void
    {
        $user = User::factory()->create([
            'name' => 'Ajay',
            'email' => 'ajay@gmail.com',
            'password' => Hash::make('password'),
        ]);

        $accessTokenA = $user->createToken('device-a');
        $accessTokenB = $user->createToken('device-b');

        $tokenA = $accessTokenA->plainTextToken;
        $tokenB = $accessTokenB->plainTextToken;

        $response = $this->withToken($tokenA)
            ->postJson('/api/logout');

        $response->assertOk();

        // Token A should be deleted.
        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $accessTokenA->accessToken->id,
        ]);

        // Token B should still exist.
        $this->assertDatabaseHas('personal_access_tokens', [
            'id' => $accessTokenB->accessToken->id,
        ]);
    }

    public function test_user_can_register_and_receive_api_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Ajay',
            'email' => 'ajay@gmail.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertCreated();

        $response->assertJsonStructure([
            'token',
        ]);

        $this->assertDatabaseHas('users', [
            'name' => 'Ajay',
            'email' => 'ajay@gmail.com',
        ]);

        $user = User::where('email', 'ajay@gmail.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_user_cannot_register_with_existing_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Ajay',
            'email' => 'ajay@gmail.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->postJson('/api/register', [
            'name' => 'Ajay',
            'email' => 'ajay@gmail.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertUnprocessable();

        $response->assertJsonPath('errors.email.0', 'The email has already been taken.');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_user_cannot_register_without_email(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Ajay',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertUnprocessable();

        $response->assertJsonPath('errors.email.0', 'The email field is required.');

        $this->assertDatabaseCount('users', 0);
    }
}
