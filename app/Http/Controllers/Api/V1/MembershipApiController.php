<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MembershipResource;
use App\Models\Membership;
use Illuminate\Http\Request;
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

    public function store(Request $request): MembershipResource
    {
        $this->authorize('create', Membership::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $membership = $request->user()->memberships()->create($validated);

        return new MembershipResource($membership);
    }

    public function update(Request $request, Membership $membership): MembershipResource
    {
        $this->authorize('update', $membership);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'duration' => ['sometimes', 'required', 'integer', 'min:1'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'description' => ['sometimes', 'nullable', 'string', 'max:500'],
        ]);

        $membership->update($validated);

        return new MembershipResource($membership);
    }

    public function destroy(Membership $membership): Response
    {
        $this->authorize('delete', $membership);

        $membership->delete();

        return response()->noContent();
    }
}
