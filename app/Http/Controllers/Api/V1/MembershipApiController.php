<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreMembershipRequest;
use App\Http\Requests\Api\V1\UpdateMembershipRequest;
use App\Http\Resources\MembershipResource;
use App\Models\Membership;
use App\Services\MembershipService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class MembershipApiController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return MembershipResource::collection(
            Membership::latest()->paginate(10)
        );
    }

    public function show(Membership $membership): MembershipResource
    {
        $this->authorize('view', $membership);

        return new MembershipResource($membership);
    }

    public function store(
        StoreMembershipRequest $request,
        MembershipService $service
    ): MembershipResource {
        $this->authorize('create', Membership::class);

        $membership = $service->create(
            $request->validated(),
            $request->user()
        );

        return new MembershipResource($membership);
    }

    public function update(
        UpdateMembershipRequest $request,
        Membership $membership,
        MembershipService $service
    ): MembershipResource {
        $this->authorize('update', $membership);

        $membership = $service->update(
            $membership,
            $request->validated()
        );

        return new MembershipResource($membership);
    }

    public function destroy(
        Membership $membership,
        MembershipService $service
    ): Response {
        $this->authorize('delete', $membership);

        if (! $service->delete($membership)) {
            abort(422, 'Неможливо видалити абонемент, призначений клієнтам.');
        }

        return response()->noContent();
    }
}
