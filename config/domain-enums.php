<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Front-end enum options target
    |--------------------------------------------------------------------------
    |
    | A single file where enum options are exported for the front-end.
    | Relative paths are resolved from the backend project root.
    |
    */
    'frontend' => [
        'target_file' => env('ENUMS_FRONTEND_TARGET_FILE', '../frontend/src/constants/enum-options.ts'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Domain enums
    |--------------------------------------------------------------------------
    |
    | "label" is optional. If omitted, the command uses "value" as label.
    | Request/resource wiring is intentionally kept manual for better control.
    |
    */

    'enums' => [
        // Gender
        [
            'enum' => 'Gender',
            'backing_type' => 'string',
            'field' => 'gender',
            'frontend_export' => 'genderOptions',
            'items' => [
                ['case' => 'MALE', 'value' => 'male', 'label' => 'Erkek'],
                ['case' => 'FEMALE', 'value' => 'female', 'label' => 'Kadın'],
            ],
        ],

        // TFA
        [
            'enum' => 'TFA',
            'backing_type' => 'int',
            'field' => 'tfa',
            'frontend_export' => 'tfaOptions',
            'items' => [
                ['case' => 'ENABLED', 'value' => 1, 'label' => 'Açık'],
                ['case' => 'DISABLED', 'value' => 0, 'label' => 'Kapalı'],
            ],
        ],

        // Account status
        [
            'enum' => 'AccountStatus',
            'backing_type' => 'int',
            'field' => 'status',
            'frontend_export' => 'accountStatusOptions',
            'items' => [
                ['case' => 'ACTIVE', 'value' => 1, 'label' => 'Aktif'],
                ['case' => 'INACTIVE', 'value' => 0, 'label' => 'Pasif'],
            ],
        ],

    ],
];
