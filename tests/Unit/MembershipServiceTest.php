<?php

namespace Tests\Unit;

use App\Jobs\MembershipCreatedJob;
use App\Models\Client;
use App\Models\Membership;
use App\Services\MembershipService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class MembershipServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_creates_membership_and_dispatches_job(): void
    {
        Queue::fake();

        $service = app(MembershipService::class);

        $membership = $service->create([
            'name' => 'Тестовий абонемент',
            'price' => 1500,
            'duration_days' => 30,
            'description' => 'Тестовий опис',
        ]);

        $this->assertDatabaseHas('memberships', [
            'id' => $membership->id,
            'name' => 'Тестовий абонемент',
            'duration' => 30,
        ]);

        Queue::assertPushed(MembershipCreatedJob::class);
    }

    public function test_service_updates_membership(): void
    {
        $membership = Membership::factory()->create([
            'name' => 'Старий абонемент',
            'duration' => 30,
        ]);

        $service = app(MembershipService::class);

        $updated = $service->update($membership, [
            'name' => 'Новий абонемент',
            'duration_days' => 60,
        ]);

        $this->assertSame('Новий абонемент', $updated->name);
        $this->assertEquals(60, $updated->duration);
    }

    public function test_service_deletes_membership_without_clients(): void
    {
        $membership = Membership::factory()->create();

        $service = app(MembershipService::class);

        $result = $service->delete($membership);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('memberships', [
            'id' => $membership->id,
        ]);
    }

    public function test_service_does_not_delete_membership_assigned_to_client(): void
    {
        $membership = Membership::factory()->create();
        $client = Client::factory()->create();

        $membership->clientMemberships()->create([
            'client_id' => $client->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'status' => 'active',
        ]);

        $service = app(MembershipService::class);

        $result = $service->delete($membership);

        $this->assertFalse($result);
        $this->assertDatabaseHas('memberships', [
            'id' => $membership->id,
        ]);
    }
}
