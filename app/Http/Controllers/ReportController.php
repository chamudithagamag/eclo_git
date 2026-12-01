<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Design;
use App\Services\ReportBuilder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private ReportBuilder $reportBuilder)
    {
    }

    public function index(): View
    {
        $designs = Design::orderBy('name')->get();

        $reports = $designs->map(fn (Design $design) => $this->reportBuilder->buildDesignReport($design));

        return view('reports.index', compact('reports'));
    }

    public function show(Design $design): View
    {
        $report = $this->reportBuilder->buildDesignReport($design);

        return view('reports.show', compact('report'));
    }

    public function pdf(Design $design): Response
    {
        $report = $this->reportBuilder->buildDesignReport($design);

        $pdf = Pdf::loadView('reports.pdf', compact('report'));

        return $pdf->stream("report-{$design->dress_code}.pdf");
    }

    public function summary(Request $request): View
    {
        $filters = $request->only(['date_from', 'date_to', 'design_id', 'status', 'customer_id', 'size', 'color']);

        $summary = $this->reportBuilder->buildOrderSummary($filters);

        $designs = Design::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();

        return view('reports.summary', compact('summary', 'designs', 'customers'));
    }

    public function summaryExport(Request $request): Response
    {
        $filters = $request->only(['date_from', 'date_to', 'design_id', 'status', 'customer_id', 'size', 'color']);

        $summary = $this->reportBuilder->buildOrderSummary($filters);

        $csv = "Order No,Date,Customer,Status,Items,Total\n";

        foreach ($summary['orders'] as $order) {
            $csv .= implode(',', [
                $order->order_no,
                $order->created_at->format('Y-m-d'),
                '"'.str_replace('"', '""', $order->customer->name).'"',
                $order->status->label(),
                $order->items->sum('quantity'),
                number_format((float) $order->total, 2, '.', ''),
            ])."\n";
        }

        return ResponseFacade::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="order-summary.csv"',
        ]);
    }
}
