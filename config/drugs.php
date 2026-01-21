<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Near Expiry Threshold
    |--------------------------------------------------------------------------
    |
    | Number of days before expiry date to consider a drug as "near expiry".
    | Default is 30 days.
    |
    */

    'near_expiry_threshold' => env('DRUG_NEAR_EXPIRY_THRESHOLD', 30),

    /*
    |--------------------------------------------------------------------------
    | Automatic Validation
    |--------------------------------------------------------------------------
    |
    | Whether to automatically validate drug expiry when creating or updating.
    | Default is true.
    |
    */

    'auto_validate_on_create' => env('DRUG_AUTO_VALIDATE_CREATE', true),
    'auto_validate_on_update' => env('DRUG_AUTO_VALIDATE_UPDATE', true),

    /*
    |--------------------------------------------------------------------------
    | Scheduled Validation
    |--------------------------------------------------------------------------
    |
    | Schedule for automatic expiry validation.
    | Default: daily at 2:00 AM
    |
    */

    'validation_schedule' => env('DRUG_VALIDATION_SCHEDULE', 'daily'),
];

