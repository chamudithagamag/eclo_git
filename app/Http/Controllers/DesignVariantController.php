<?php

namespace App\Http\Controllers;

use App\Models\Design;
use App\Models\DesignVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DesignVariantController extends Controller
{
    public function store(Request $request, Design $design): RedirectResponse
    {
        $data = $request->validate([
            'size' => ['required', 'string', 'max:20'],
            'color' => ['required', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
        ]);

        $variant = $design->variants()
            ->where('size', $data['size'])
            ->where('color', $data['color'])
            ->first();

        if ($variant) {
            $variant->increment('quantity', $data['quantity']);
            $variant->update(['reorder_level' => $data['reorder_level']]);
        } else {
            $design->variants()->create($data);
        }

        return back()->with('success', 'Stock variant saved.');
    }

    public function update(Request $request, DesignVariant $variant): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
        ]);

        $variant->update($data);

        return back()->with('success', 'Stock updated.');
    }

    public function destroy(DesignVariant $variant): RedirectResponse
    {
        $variant->delete();

        return back()->with('success', 'Variant removed.');
    }
}
