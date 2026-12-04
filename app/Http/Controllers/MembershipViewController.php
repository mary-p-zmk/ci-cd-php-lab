<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use Illuminate\Http\Request;

class MembershipViewController extends Controller
{
    public function index()
    {
        $memberships = Membership::withCount('clients')->get();

        return view('memberships.index', compact('memberships'));
    }

    public function create()
    {
        return view('memberships.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        Membership::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'duration' => $validated['duration_days'],
            'description' => $validated['description'],
        ]);

        return redirect()
            ->route('memberships.web.index')
            ->with('success', 'Абонемент успішно створено!');
    }

    public function edit(string $id)
    {
        $membership = Membership::findOrFail($id);

        return view('memberships.edit', compact('membership'));
    }

    public function update(Request $request, string $id)
    {
        $membership = Membership::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        $membership->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'duration' => $validated['duration_days'],
            'description' => $validated['description'],
        ]);

        return redirect()
            ->route('memberships.web.index')
            ->with('success', 'Абонемент успішно оновлено!');
    }

    public function destroy(string $id)
    {
        $membership = Membership::findOrFail($id);

        if ($membership->clientMemberships()->exists()) {
            return redirect()
                ->route('memberships.web.index')
                ->with('error', 'Неможливо видалити абонемент, який призначений клієнтам.');
        }

        $membership->delete();

        return redirect()
            ->route('memberships.web.index')
            ->with('success', 'Абонемент успішно видалено!');
    }
}
