<?php

namespace App\Jobs;

use App\Models\Membership;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class MembershipCreatedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $membershipId
    ) {}

    public function handle(): void
    {
        $membership = Membership::find($this->membershipId);

        if (! $membership) {
            return;
        }

        Log::info('Нове членство створено', [
            'membership_id' => $membership->id,
            'name' => $membership->name,
            'price' => $membership->price,
        ]);
    }
}
