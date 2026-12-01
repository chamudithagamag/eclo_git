<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $materials = Material::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('code', 'like', $term));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('stock_status'), function ($q) use ($request) {
                match ($request->string('stock_status')->value()) {
                    'out_of_stock' => $q->where('stock_quantity', '<=', 0),
                    'low_stock' => $q->where('stock_quantity', '>', 0)->whereColumn('stock_quantity', '<=', 'reorder_level'),
                    'in_stock' => $q->whereColumn('stock_quantity', '>', 'reorder_level'),
                    default => null,
                };
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $categories = Material::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');

        return view('materials.index', compact('materials', 'categories'));
    }

    public function create(): View
    {
        return view('materials.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Material::create($data);

        return redirect()->route('materials.index')->with('success', 'Material added.');
    }

    public function edit(Material $material): View
    {
        return view('materials.edit', compact('material'));
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $data = $this->validated($request, $material);

        $material->update($data);

        return redirect()->route('materials.index')->with('success', 'Material updated.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        $material->delete();

        return redirect()->route('materials.index')->with('success', 'Material removed.');
    }

    private function validated(Request $request, ?Material $material = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', 'unique:materials,code,'.($material?->id).',id'],
            'category' => ['nullable', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:50'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'numeric', 'min:0'],
            'reorder_level' => ['required', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
