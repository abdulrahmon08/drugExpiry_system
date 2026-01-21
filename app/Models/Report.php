<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'report_type',
        'report_data',
        'file_path',
        'user_id',
    ];

    protected $casts = [
        'report_data' => 'array',
    ];

    /**
     * Get the user who generated this report
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
