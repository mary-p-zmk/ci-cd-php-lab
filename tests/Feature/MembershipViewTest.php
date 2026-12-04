<?php

namespace Tests\Feature;

use App\Jobs\MembershipCreatedJob;
use App\Models\Membership;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class MembershipViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_membership_list_page_is_displayed(): void
    {
        $membership = Membership::factory()->create([
            'name' => 'Стандартний абонемент',
        ]);

        $response = $this->get(route('memberships.web.index'));

        $response->assertOk();
        $response->assertSee($membership->name);
    }

    public function test_membership_creation_page_is_displayed(): void
    {
        $response = $this->get(route('memberships.web.create'));

        $response->assertOk();
        $response->assertSee('Додати абонемент');
    }

    public function test_membership_can_be_created(): void
    {
        Queue::fake();

        $response = $this->post(route('memberships.web.store'), [
            'name' => 'Новий абонемент',
            'price' => 1500,
            'duration_days' => 30,
            'description' => 'Доступ до тренажерного залу',
        ]);

        $response->assertRedirect(route('memberships.web.index'));

        $this->assertDatabaseHas('memberships', [
            'name' => 'Новий абонемент',
            'price' => 1500,
            'duration' => 30,
        ]);

        Queue::assertPushed(MembershipCreatedJob::class);
    }

    public function test_membership_creation_requires_valid_data(): void
    {
        $response = $this->post(route('memberships.web.store'), []);

        $response->assertSessionHasErrors([
            'name',
            'price',
            'duration_days',
            'description',
        ]);
    }

    public function test_membership_can_be_updated(): void
    {
        $membership = Membership::factory()->create();

        $response = $this->put(
            route('memberships.web.update', $membership->id),
            [
                'name' => 'Оновлений абонемент',
                'price' => 1800,
                'duration_days' => 60,
                'description' => 'Оновлений опис',
            ]
        );

        $response->assertRedirect(route('memberships.web.index'));

        $this->assertDatabaseHas('memberships', [
            'id' => $membership->id,
            'name' => 'Оновлений абонемент',
            'duration' => 60,
        ]);
    }

    public function test_membership_can_be_deleted(): void
    {
        $membership = Membership::factory()->create();

        $response = $this->delete(
            route('memberships.web.destroy', $membership->id)
        );

        $response->assertRedirect(route('memberships.web.index'));

        $this->assertDatabaseMissing('memberships', [
            'id' => $membership->id,
        ]);
    }
}
