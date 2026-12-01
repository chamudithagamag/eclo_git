<?php

namespace App\Http\Controllers;

use App\Enums\ProductionStatus;
use App\Exceptions\InsufficientMaterialException;
use App\Models\Design;
use App\Models\ProductionBatch;
use App\Services\ProductionCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductionBatchController extends Controller
{
    public function __construct(private ProductionCalculator $productionCalculator)
    {
    }

    public function index(Request $request): View
    {
        $batches = ProductionBatch::query()
            ->with('design')
            ->when($request->filled('design_id'), fn ($q) => $q->where('design_id', $request->integer('design_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $designs = Design::orderBy('name')->get();

        return view('production-batches.index', compact('batches', 'designs'));
    }

    public function create(): View
    {
        $designs = Design::orderBy('name')->get();

        return view('production-batches.create', compact('designs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'design_id' => ['required', 'exists:designs,id'],
            'planned_quantity' => ['required', 'integer', 'min:1'],
            'start_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $batch = ProductionBatch::create($data + ['status' => ProductionStatus::Planned]);

        return redirect()->route('production-batches.show', $batch)->with('success', 'Production batch created.');
    }

    public function show(ProductionBatch $productionBatch): View
    {
        $productionBatch->load(['design.materials', 'items']);

        $allocatedQuantity = (int) $productionBatch->items->sum('quantity');
        $insufficientMaterials = $allocatedQuantity > 0
            ? $this->productionCalculator->insufficientMaterials($productionBatch->design, $allocatedQuantity)
            : collect();

        return view('production-batches.show', [
            'batch' => $productionBatch,
            'insufficientMaterials' => $insufficientMaterials,
        ]);
    }

    public function addItem(Request $request, ProductionBatch $productionBatch): RedirectResponse
    {
        if ($productionBatch->status === ProductionStatus::Completed) {
            return back()->with('error', 'This batch is already completed.');
        }

        $data = $request->validate([
            'size' => ['required', 'string', 'max:20'],
            'color' => ['required', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $productionBatch->items()->create($data);

        if ($productionBatch->status === ProductionStatus::Planned) {
            $productionBatch->update(['status' => ProductionStatus::InProgress]);
        }

        return back()->with('success', 'Allocation added.');
    }

    public function removeItem(ProductionBatch $productionBatch, \App\Models\ProductionBatchItem $item): RedirectResponse
    {
        if ($productionBatch->status === ProductionStatus::Completed) {
            return back()->with('error', 'This batch is already completed.');
        }

        $item->delete();

        return back()->with('success', 'Allocation removed.');
    }

    public function complete(ProductionBatch $productionBatch): RedirectResponse
    {
        if ($productionBatch->status === ProductionStatus::Completed) {
            return back()->with('error', 'This batch is already completed.');
        }

        $productionBatch->loadMissing('items', 'design');

        if ($productionBatch->items->isEmpty()) {
            return back()->with('error', 'Add at least one size/color allocation before completing the batch.');
        }

        $totalQuantity = (int) $productionBatch->items->sum('quantity');

        try {
            DB::transaction(function () use ($productionBatch, $totalQuantity) {
                $this->productionCalculator->consumeMaterials($productionBatch->design, $totalQuantity);

                foreach ($productionBatch->items as $item) {
                    $variant = $productionBatch->design->variants()
                        ->where('size', $item->size)
                        ->where('color', $item->color)
                        ->first();

                    if ($variant) {
                        $variant->increment('quantity', $item->quantity);
                    } else {
                        $productionBatch->design->variants()->create([
                            'size' => $item->size,
                            'color' => $item->color,
                            'quantity' => $item->quantity,
                            'reorder_level' => 5,
                        ]);
                    }
                }

                $productionBatch->update([
                    'produced_quantity' => $totalQuantity,
                    'end_date' => $productionBatch->end_date ?? now()->toDateString(),
                    'status' => ProductionStatus::Completed,
                ]);
            });
        } catch (InsufficientMaterialException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('production-batches.show', $productionBatch)
            ->with('success', 'Batch completed. Raw materials consumed and finished stock updated.');
    }
}
