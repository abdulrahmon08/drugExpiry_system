<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Drug extends Model
{
    use HasFactory;
    protected $fillable = [
        'drug_name',
        'drug_category',
        'batch_number',
        'quantity',
        'expiry_date',
        'unit_price',
        'supplier',
        'location',
        'status',
        'user_id',
        'drug_category_id',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'unit_price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    /**
     * Get the user who added this drug
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the drug category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(DrugCategory::class, 'drug_category_id');
    }

    /**
     * Get all alerts for this drug
     */
    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    /**
     * Check if drug is expired
     */
    public function isExpired(): bool
    {
        return $this->expiry_date->isPast();
    }

    /**
     * Check if drug is near expiry (within 30 days)
     */
    public function isNearExpiry(int $days = 30): bool
    {
        if ($this->expiry_date->isPast()) {
            return false;
        }
        $daysUntilExpiry = now()->diffInDays($this->expiry_date, false);
        return $daysUntilExpiry > 0 && $daysUntilExpiry <= $days;
    }

    /**
     * Get days until expiry
     */
    public function daysUntilExpiry(): int
    {
        if ($this->isExpired()) {
            return 0;
        }
        return $this->expiry_date->diffInDays(now());
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeColor(): string
    {
        return match($this->status) {
            'expired' => 'danger',
            'disposed' => 'secondary',
            default => 'success',
        };
    }

    /**
     * Scope for active drugs
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for expired drugs
     */
    public function scopeExpired($query)
    {
        return $query->where('status', 'expired')
            ->orWhere('expiry_date', '<', now());
    }

    /**
     * Scope for near expiry drugs
     */
    public function scopeNearExpiry($query, int $days = 30)
    {
        return $query->where('expiry_date', '>', now())
            ->where('expiry_date', '<=', now()->addDays($days))
            ->where('status', '!=', 'expired');
    }
}
