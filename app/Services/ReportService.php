<?php

namespace App\Services;

use App\Models\Drug;
use App\Models\Alert;
use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReportService
{
    /**
     * Generate inventory report
     */
    public function generateInventoryReport(array $filters = []): array
    {
        $query = Drug::with(['user', 'category']);

        // Apply filters
        if (isset($filters['status']) && $filters['status']) {
            if ($filters['status'] === 'expired') {
                $query->expired();
            } elseif ($filters['status'] === 'near_expiry') {
                $query->nearExpiry();
            } else {
                $query->where('status', $filters['status']);
            }
        }

        if (isset($filters['category']) && $filters['category']) {
            $query->where('drug_category_id', $filters['category']);
        }

        if (isset($filters['date_from']) && $filters['date_from']) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to']) && $filters['date_to']) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        $drugs = $query->orderBy('drug_name')->get();

        $summary = [
            'total_drugs' => $drugs->count(),
            'total_quantity' => $drugs->sum('quantity'),
            'total_value' => $drugs->sum(function($drug) {
                return $drug->quantity * ($drug->unit_price ?? 0);
            }),
            'expired_count' => $drugs->where('status', 'expired')->count(),
            'near_expiry_count' => $drugs->filter(function($drug) {
                return $drug->isNearExpiry();
            })->count(),
        ];

        return [
            'drugs' => $drugs,
            'summary' => $summary,
            'filters' => $filters,
            'generated_at' => now(),
        ];
    }

    /**
     * Generate expired drugs report
     */
    public function generateExpiredDrugsReport(array $filters = []): array
    {
        $query = Drug::with(['user', 'category'])->expired();

        if (isset($filters['date_from']) && $filters['date_from']) {
            $query->where('expiry_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to']) && $filters['date_to']) {
            $query->where('expiry_date', '<=', $filters['date_to']);
        }

        $drugs = $query->orderBy('expiry_date')->get();

        $summary = [
            'total_expired' => $drugs->count(),
            'total_quantity' => $drugs->sum('quantity'),
            'total_value' => $drugs->sum(function($drug) {
                return $drug->quantity * ($drug->unit_price ?? 0);
            }),
        ];

        return [
            'drugs' => $drugs,
            'summary' => $summary,
            'filters' => $filters,
            'generated_at' => now(),
        ];
    }

    /**
     * Generate near expiry drugs report
     */
    public function generateNearExpiryReport(array $filters = []): array
    {
        $threshold = config('drugs.near_expiry_threshold', 30);
        $query = Drug::with(['user', 'category'])->nearExpiry($threshold);

        if (isset($filters['days']) && $filters['days']) {
            $threshold = (int) $filters['days'];
            $query = Drug::with(['user', 'category'])
                ->where('status', '!=', 'expired')
                ->where('expiry_date', '>', now())
                ->where('expiry_date', '<=', now()->addDays($threshold));
        }

        $drugs = $query->orderBy('expiry_date')->get();

        $summary = [
            'total_near_expiry' => $drugs->count(),
            'total_quantity' => $drugs->sum('quantity'),
            'total_value' => $drugs->sum(function($drug) {
                return $drug->quantity * ($drug->unit_price ?? 0);
            }),
            'threshold_days' => $threshold,
        ];

        return [
            'drugs' => $drugs,
            'summary' => $summary,
            'filters' => $filters,
            'generated_at' => now(),
        ];
    }

    /**
     * Generate stock level report
     */
    public function generateStockLevelReport(array $filters = []): array
    {
        $query = Drug::with(['user', 'category'])->where('status', 'active');

        if (isset($filters['low_stock']) && $filters['low_stock']) {
            $threshold = (int) ($filters['low_stock_threshold'] ?? 10);
            $query->where('quantity', '<=', $threshold);
        }

        if (isset($filters['category']) && $filters['category']) {
            $query->where('drug_category_id', $filters['category']);
        }

        $drugs = $query->orderBy('quantity')->get();

        $summary = [
            'total_drugs' => $drugs->count(),
            'total_quantity' => $drugs->sum('quantity'),
            'low_stock_count' => $drugs->filter(function($drug) {
                return $drug->quantity <= 10;
            })->count(),
        ];

        return [
            'drugs' => $drugs,
            'summary' => $summary,
            'filters' => $filters,
            'generated_at' => now(),
        ];
    }

    /**
     * Generate alerts report
     */
    public function generateAlertsReport(array $filters = []): array
    {
        $query = Alert::with(['drug', 'user']);

        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['type']) && $filters['type']) {
            $query->where('alert_type', $filters['type']);
        }

        if (isset($filters['date_from']) && $filters['date_from']) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to']) && $filters['date_to']) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        $alerts = $query->orderBy('created_at', 'desc')->get();

        $summary = [
            'total_alerts' => $alerts->count(),
            'active_alerts' => $alerts->where('status', 'active')->count(),
            'resolved_alerts' => $alerts->where('status', 'resolved')->count(),
            'expired_alerts' => $alerts->where('alert_type', 'expired')->count(),
            'near_expiry_alerts' => $alerts->where('alert_type', 'near_expiry')->count(),
        ];

        return [
            'alerts' => $alerts,
            'summary' => $summary,
            'filters' => $filters,
            'generated_at' => now(),
        ];
    }

    /**
     * Save report to database
     */
    public function saveReport(string $reportType, array $reportData, ?string $filePath = null): Report
    {
        return Report::create([
            'report_type' => $reportType,
            'report_data' => $reportData,
            'file_path' => $filePath,
            'user_id' => Auth::id(),
        ]);
    }
}

