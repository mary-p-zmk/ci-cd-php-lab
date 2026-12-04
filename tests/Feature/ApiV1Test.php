<?php

namespace Tests\Feature;

use App\Jobs\MembershipCreatedJob;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'user',
                'token',
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'user', 'token']);
    }

    public function test_memberships_are_publicly_accessible(): void
    {
        Membership::factory()->count(2)->create();

        $response = $this->getJson('/api/v1/memberships');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_guest_cannot_create_membership(): void
    {
        $response = $this->postJson('/api/v1/memberships', [
            'name' => 'VIP',
            'duration' => 30,
            'price' => 1500,
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_create_membership(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/memberships', [
                'name' => 'VIP',
                'duration' => 30,
                'price' => 1500,
                'description' => 'VIP membership',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'VIP');

        $this->assertDatabaseHas('memberships', [
            'name' => 'VIP',
            'user_id' => $user->id,
        ]);

        Queue::assertPushed(MembershipCreatedJob::class);
    }

    public function test_user_cannot_update_another_users_membership(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $membership = Membership::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($anotherUser, 'sanctum')
            ->putJson("/api/v1/memberships/{$membership->id}", [
                'name' => 'Updated membership',
            ]);

        $response->assertStatus(403);
    }
}
