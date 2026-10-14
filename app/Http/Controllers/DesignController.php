<?php

namespace App\Http\Controllers;

use App\Models\Design;
use App\Models\Material;
use App\Services\ProductionCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DesignController extends Controller
{
    public function index(Request $request): View
    {
        $designs = Design::query()
            ->withSum('variants as total_stock', 'quantity')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('dress_code', 'like', $term));
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('designs.index', compact('designs'));
    }

    public function create(): View
    {
        $materials = Material::orderBy('name')->get();

        return view('designs.create', compact('materials'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'dress_code' => ['nullable', 'string', 'max:50', 'unique:designs,dress_code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cost_per_item' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'max:4096'],
            'materials' => ['array'],
            'materials.*' => ['integer', 'exists:materials,id'],
            'quantities' => ['array'],
            'quantities.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('designs', 'public');
        }

        $design = Design::create($data);

        $this->syncMaterials($design, $request);

        return redirect()->route('designs.show', $design)->with('success', 'Design created.');
    }

    public function show(Design $design): View
    {
        $design->load(['variants' => fn ($q) => $q->orderBy('size')->orderBy('color'), 'materials']);

        $calculator = app(ProductionCalculator::class);
        $maxProducible = $calculator->maxProducible($design);
        $limitingMaterial = $calculator->limitingMaterial($design);
        $availableMaterials = Material::orderBy('name')->get();

        return view('designs.show', compact('design', 'maxProducible', 'limitingMaterial', 'availableMaterials'));
    }

    public function edit(Design $design): View
    {
        $design->load('materials');
        $materials = Material::orderBy('name')->get();

        return view('designs.edit', compact('design', 'materials'));
    }

    public function update(Request $request, Design $design): RedirectResponse
    {
        $data = $request->validate([
            'dress_code' => ['required', 'string', 'max:50', 'unique:designs,dress_code,'.$design->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cost_per_item' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'max:4096'],
            'materials' => ['array'],
            'materials.*' => ['integer', 'exists:materials,id'],
            'quantities' => ['array'],
            'quantities.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            if ($design->image_path) {
                Storage::disk('public')->delete($design->image_path);
            }
            $data['image_path'] = $request->file('image')->store('designs', 'public');
        }

        $design->update($data);

        $this->syncMaterials($design, $request);

        return redirect()->route('designs.show', $design)->with('success', 'Design updated.');
    }

    public function destroy(Design $design): RedirectResponse
    {
        $design->delete();

        return redirect()->route('designs.index')->with('success', 'Design deleted.');
    }

    private function syncMaterials(Design $design, Request $request): void
    {
        $selected = collect($request->input('materials', []));
        $quantities = $request->input('quantities', []);

        $sync = $selected->mapWithKeys(function ($materialId) use ($quantities) {
            return [$materialId => ['quantity_required' => $quantities[$materialId] ?? 0]];
        });

        $design->materials()->sync($sync);
    }
}
