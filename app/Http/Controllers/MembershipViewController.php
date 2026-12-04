<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMembershipRequest;
use App\Http\Requests\UpdateMembershipRequest;
use App\Models\Membership;
use App\Services\MembershipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MembershipViewController extends Controller
{
    public function index(): View
    {
        $memberships = Membership::withCount('clients')->get();

        return view('memberships.index', compact('memberships'));
    }

    public function create(): View
    {
        return view('memberships.create');
    }

    public function store(
        StoreMembershipRequest $request,
        MembershipService $service
    ): RedirectResponse {
        $service->create($request->validated());

        return redirect()
            ->route('memberships.web.index')
            ->with('success', 'Абонемент успішно створено!');
    }

    public function edit(Membership $membership): View
    {
        return view('memberships.edit', compact('membership'));
    }

    public function update(
        UpdateMembershipRequest $request,
        Membership $membership,
        MembershipService $service
    ): RedirectResponse {
        $service->update($membership, $request->validated());

        return redirect()
            ->route('memberships.web.index')
            ->with('success', 'Абонемент успішно оновлено!');
    }

    public function destroy(
        Membership $membership,
        MembershipService $service
    ): RedirectResponse {
        if (! $service->delete($membership)) {
            return redirect()
                ->route('memberships.web.index')
                ->with('error', 'Неможливо видалити абонемент, призначений клієнтам.');
        }

        return redirect()
            ->route('memberships.web.index')
            ->with('success', 'Абонемент успішно видалено!');
    }
}
