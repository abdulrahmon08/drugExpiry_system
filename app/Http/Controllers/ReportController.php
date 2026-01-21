<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use App\Models\DrugCategory;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display report selection page
     */
    public function index()
    {
        $categories = DrugCategory::all();
        return view('reports.index', compact('categories'));
    }

    /**
     * Generate and display report
     */
    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:inventory,expired,near_expiry,stock_level,alerts',
            'format' => 'required|in:view,pdf,excel',
        ]);

        $reportType = $request->report_type;
        $format = $request->format;
        $filters = $request->except(['report_type', 'format', '_token']);

        // Generate report data
        $reportData = match($reportType) {
            'inventory' => $this->reportService->generateInventoryReport($filters),
            'expired' => $this->reportService->generateExpiredDrugsReport($filters),
            'near_expiry' => $this->reportService->generateNearExpiryReport($filters),
            'stock_level' => $this->reportService->generateStockLevelReport($filters),
            'alerts' => $this->reportService->generateAlertsReport($filters),
        };

        // Save report record
        $this->reportService->saveReport($reportType, $filters);

        // Return based on format
        if ($format === 'pdf') {
            return $this->exportToPdf($reportType, $reportData);
        } elseif ($format === 'excel') {
            return $this->exportToExcel($reportType, $reportData);
        } else {
            return view('reports.view', compact('reportType', 'reportData'));
        }
    }

    /**
     * Export report to PDF
     */
    protected function exportToPdf(string $reportType, array $reportData)
    {
        // For now, use a generic PDF view
        $pdf = Pdf::loadView('reports.pdf.generic', [
            'reportType' => $reportType,
            'reportData' => $reportData,
        ]);
        $filename = $reportType . '_report_' . now()->format('Y-m-d_His') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Export report to Excel
     */
    protected function exportToExcel(string $reportType, array $reportData)
    {
        $filename = $reportType . '_report_' . now()->format('Y-m-d_His') . '.xlsx';
        
        return Excel::download(new \App\Exports\ReportExport($reportType, $reportData), $filename);
    }
}
