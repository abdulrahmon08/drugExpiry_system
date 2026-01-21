<?php

namespace App\Services;

use App\Models\Drug;
use App\Models\Alert;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ExpiryValidationService
{
    /**
     * Default number of days before expiry to consider as "near expiry"
     */
    protected int $nearExpiryThreshold;

    public function __construct()
    {
        // Get threshold from config, default to 30 days
        $this->nearExpiryThreshold = config('drugs.near_expiry_threshold', 30);
    }

    /**
     * Validate a single drug's expiry status
     */
    public function validateDrug(Drug $drug): array
    {
        $result = [
            'drug_id' => $drug->id,
            'drug_name' => $drug->drug_name,
            'expiry_date' => $drug->expiry_date,
            'is_expired' => false,
            'is_near_expiry' => false,
            'days_until_expiry' => 0,
            'status_changed' => false,
            'alert_created' => false,
        ];

        $today = Carbon::today();
        $expiryDate = Carbon::parse($drug->expiry_date);
        $daysUntilExpiry = $today->diffInDays($expiryDate, false);

        $result['days_until_expiry'] = $daysUntilExpiry;

        // Check if expired
        if ($expiryDate->isPast()) {
            $result['is_expired'] = true;
            
            // Update status if not already expired
            if ($drug->status !== 'expired') {
                $drug->update(['status' => 'expired']);
                $result['status_changed'] = true;
            }

            // Create expired alert if doesn't exist
            $this->createExpiredAlert($drug);
            $result['alert_created'] = true;
        }
        // Check if near expiry
        elseif ($daysUntilExpiry <= $this->nearExpiryThreshold && $daysUntilExpiry > 0) {
            $result['is_near_expiry'] = true;

            // Update status if not already near_expiry
            if ($drug->status !== 'near_expiry') {
                $drug->update(['status' => 'near_expiry']);
                $result['status_changed'] = true;
            }

            // Create near expiry alert if doesn't exist
            $this->createNearExpiryAlert($drug);
            $result['alert_created'] = true;
        }
        // Drug is still valid
        else {
            // If drug was previously expired or near expiry, update to active
            if (in_array($drug->status, ['expired', 'near_expiry', 'disposed'])) {
                // Don't auto-change if manually set to disposed
                if ($drug->status !== 'disposed') {
                    $drug->update(['status' => 'active']);
                    $result['status_changed'] = true;
                    
                    // Resolve any active alerts for this drug
                    $this->resolveAlertsForDrug($drug);
                }
            }
        }

        return $result;
    }

    /**
     * Validate all drugs in the system
     */
    public function validateAllDrugs(): array
    {
        $drugs = Drug::where('status', '!=', 'disposed')->get();
        $results = [
            'total_checked' => $drugs->count(),
            'expired' => 0,
            'near_expiry' => 0,
            'status_changed' => 0,
            'alerts_created' => 0,
            'details' => [],
        ];

        foreach ($drugs as $drug) {
            $result = $this->validateDrug($drug);
            
            if ($result['is_expired']) {
                $results['expired']++;
            }
            if ($result['is_near_expiry']) {
                $results['near_expiry']++;
            }
            if ($result['status_changed']) {
                $results['status_changed']++;
            }
            if ($result['alert_created']) {
                $results['alerts_created']++;
            }

            $results['details'][] = $result;
        }

        return $results;
    }

    /**
     * Validate drugs expiring within a specific number of days
     */
    public function validateNearExpiryDrugs(int $days = null): array
    {
        $days = $days ?? $this->nearExpiryThreshold;
        $drugs = Drug::where('status', '!=', 'disposed')
            ->where('expiry_date', '>', Carbon::today())
            ->where('expiry_date', '<=', Carbon::today()->addDays($days))
            ->get();

        $results = [
            'total_checked' => $drugs->count(),
            'alerts_created' => 0,
            'details' => [],
        ];

        foreach ($drugs as $drug) {
            $result = $this->validateDrug($drug);
            if ($result['alert_created']) {
                $results['alerts_created']++;
            }
            $results['details'][] = $result;
        }

        return $results;
    }

    /**
     * Create an alert for expired drug
     */
    protected function createExpiredAlert(Drug $drug): void
    {
        // Check if active expired alert already exists
        $existingAlert = Alert::where('drug_id', $drug->id)
            ->where('alert_type', 'expired')
            ->where('status', 'active')
            ->first();

        if (!$existingAlert) {
            Alert::create([
                'alert_type' => 'expired',
                'alert_message' => "Drug '{$drug->drug_name}' (Batch: {$drug->batch_number}) has expired on {$drug->expiry_date->format('M d, Y')}.",
                'drug_id' => $drug->id,
                'status' => 'active',
            ]);

            Log::info("Expired alert created for drug: {$drug->drug_name} (ID: {$drug->id})");
        }
    }

    /**
     * Create an alert for near expiry drug
     */
    protected function createNearExpiryAlert(Drug $drug): void
    {
        // Check if active near expiry alert already exists
        $existingAlert = Alert::where('drug_id', $drug->id)
            ->where('alert_type', 'near_expiry')
            ->where('status', 'active')
            ->first();

        if (!$existingAlert) {
            $daysUntilExpiry = $drug->daysUntilExpiry();
            Alert::create([
                'alert_type' => 'near_expiry',
                'alert_message' => "Drug '{$drug->drug_name}' (Batch: {$drug->batch_number}) will expire in {$daysUntilExpiry} days on {$drug->expiry_date->format('M d, Y')}.",
                'drug_id' => $drug->id,
                'status' => 'active',
            ]);

            Log::info("Near expiry alert created for drug: {$drug->drug_name} (ID: {$drug->id})");
        }
    }

    /**
     * Get the near expiry threshold
     */
    public function getNearExpiryThreshold(): int
    {
        return $this->nearExpiryThreshold;
    }

    /**
     * Set the near expiry threshold
     */
    public function setNearExpiryThreshold(int $days): void
    {
        $this->nearExpiryThreshold = $days;
    }

    /**
     * Resolve alerts for a drug (when drug is updated or disposed)
     */
    public function resolveAlertsForDrug(Drug $drug): void
    {
        Alert::where('drug_id', $drug->id)
            ->where('status', 'active')
            ->update([
                'status' => 'resolved',
                'resolved_at' => now(),
            ]);
    }
}

