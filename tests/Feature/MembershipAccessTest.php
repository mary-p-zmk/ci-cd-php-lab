<?php

namespace Tests\Feature;

use App\Models\Membership;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_membership_list_returns_successful_response(): void
    {
        Membership::factory()->count(2)->create();

        $response = $this->getJson('/memberships');

        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_membership_can_be_created_with_valid_header(): void
    {
        $response = $this->withHeader(
            'X-Fitness-Client',
            'fitness-app'
        )->postJson('/memberships', [
            'name' => 'VIP абонемент',
            'price' => 3500,
            'duration_days' => 90,
            'description' => 'Повний доступ до послуг фітнес-центру',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'VIP абонемент')
            ->assertHeader('X-Security-Policy', 'Enforced');

        $this->assertDatabaseHas('memberships', [
            'name' => 'VIP абонемент',
            'duration' => 90,
        ]);
    }

    public function test_membership_creation_without_valid_header_is_forbidden(): void
    {
        $response = $this->postJson('/memberships', [
            'name' => 'VIP абонемент',
            'price' => 3500,
            'duration_days' => 90,
            'description' => 'Повний доступ до послуг фітнес-центру',
        ]);

        $response->assertStatus(403);
    }

    public function test_missing_membership_returns_not_found(): void
    {
        $response = $this->getJson('/memberships/999');

        $response->assertStatus(404)
            ->assertJson([
                'message' => 'Абонемент не знайдено',
            ]);
    }
}
