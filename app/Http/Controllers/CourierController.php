<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    public function index(): View
    {
        $couriers = Courier::orderBy('name')->get();

        return view('couriers.index', compact('couriers'));
    }

    public function create(): View
    {
        return view('couriers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Courier::create($this->validated($request));

        return redirect()->route('couriers.index')->with('success', 'Courier added.');
    }

    public function edit(Courier $courier): View
    {
        return view('couriers.edit', compact('courier'));
    }

    public function update(Request $request, Courier $courier): RedirectResponse
    {
        $courier->update($this->validated($request));

        return redirect()->route('couriers.index')->with('success', 'Courier updated.');
    }

    public function toggleSync(Courier $courier): RedirectResponse
    {
        $courier->update(['sync_enabled' => ! $courier->sync_enabled]);

        return back()->with('success', "Syncing for {$courier->name} is now ".($courier->sync_enabled ? 'ON' : 'OFF').'.');
    }

    public function destroy(Courier $courier): RedirectResponse
    {
        $courier->delete();

        return redirect()->route('couriers.index')->with('success', 'Courier removed.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'api_base_url' => ['nullable', 'url', 'max:255'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
