<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\ProductionStatus;
use App\Models\Design;
use App\Models\DesignVariant;
use App\Models\Material;
use App\Models\Order;
use App\Models\ProductionBatch;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', OrderStatus::Pending)->count();
        $deliveredOrders = Order::where('status', OrderStatus::Delivered)->count();
        $returnedOrders = Order::where('status', OrderStatus::Returned)->count();
        $cancelledOrders = Order::where('status', OrderStatus::Cancelled)->count();
        $waitingOrders = Order::whereIn('status', OrderStatus::waiting())->count();

        $lowStockVariants = DesignVariant::with('design')
            ->whereColumn('quantity', '<=', 'reorder_level')
            ->orderBy('quantity')
            ->limit(6)
            ->get();

        $lowStockMaterials = Material::whereColumn('stock_quantity', '<=', 'reorder_level')
            ->where('stock_quantity', '>', 0)
            ->orderBy('stock_quantity')
            ->limit(6)
            ->get();

        $outOfStockMaterials = Material::where('stock_quantity', '<=', 0)->count();
        $totalMaterials = Material::count();

        $totalDesigns = Design::count();
        $outOfStockDesigns = Design::whereDoesntHave('variants', fn ($q) => $q->where('quantity', '>', 0))->count();
        $availableDesigns = $totalDesigns - $outOfStockDesigns;

        $statusBreakdown = Order::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->mapWithKeys(fn ($total, $status) => [$status instanceof OrderStatus ? $status->value : $status => $total]);

        $ordersLast7Days = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);

            return [
                'label' => $date->format('M d'),
                'count' => Order::whereDate('created_at', $date->toDateString())->count(),
            ];
        });

        $catalogDesigns = Design::with('variants')
            ->latest()
            ->limit(8)
            ->get();

        $recentOrders = Order::with(['customer', 'items'])
            ->latest()
            ->limit(6)
            ->get();

        $pipelineCounts = ProductionBatch::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->mapWithKeys(fn ($total, $status) => [$status instanceof ProductionStatus ? $status->value : $status => $total]);

        $productionPipeline = collect(ProductionStatus::cases())->map(fn (ProductionStatus $status) => [
            'status' => $status,
            'total' => $pipelineCounts[$status->value] ?? 0,
        ]);

        $ordersToday = Order::whereDate('created_at', today())->count();
        $revenueToday = Order::whereDate('created_at', today())->sum('total');

        $bannerPath = Setting::get('dashboard_banner_path');
        $dashboardBannerUrl = $bannerPath ? asset('storage/'.$bannerPath) : null;

        return view('dashboard.index', compact(
            'totalOrders', 'pendingOrders', 'deliveredOrders', 'returnedOrders', 'cancelledOrders', 'waitingOrders',
            'lowStockVariants', 'lowStockMaterials', 'outOfStockMaterials', 'totalMaterials',
            'totalDesigns', 'availableDesigns', 'outOfStockDesigns',
            'statusBreakdown', 'ordersLast7Days',
            'catalogDesigns', 'recentOrders', 'productionPipeline',
            'ordersToday', 'revenueToday', 'dashboardBannerUrl',
        ));
    }
}
