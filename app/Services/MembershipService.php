<?php

namespace App\Services;

use App\Jobs\MembershipCreatedJob;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MembershipService
{
    public function create(array $data, ?User $user = null): Membership
    {
        return DB::transaction(function () use ($data, $user) {
            if (isset($data['duration_days'])) {
                $data['duration'] = $data['duration_days'];
                unset($data['duration_days']);
            }

            if ($user !== null) {
                $data['user_id'] = $user->id;
            }

            $membership = Membership::create($data);

            MembershipCreatedJob::dispatch($membership->id)->afterCommit();

            return $membership;
        });
    }

    public function update(Membership $membership, array $data): Membership
    {
        return DB::transaction(function () use ($membership, $data) {
            if (isset($data['duration_days'])) {
                $data['duration'] = $data['duration_days'];
                unset($data['duration_days']);
            }

            $membership->update($data);

            return $membership->refresh();
        });
    }

    public function delete(Membership $membership): bool
    {
        return DB::transaction(function () use ($membership) {
            if ($membership->clientMemberships()->exists()) {
                return false;
            }

            return (bool) $membership->delete();
        });
    }
}
