<?php

use App\Core\Constants\Admin\Logs\ActivityLogConstants;
use App\Core\Models\DynamicConfig;
use App\Core\Models\Logs\ExceptionLog;
use App\Core\Models\Logs\InfoLog;
use App\Core\Models\Logs\RequestLog;
use App\Core\Models\Logs\ScheduleLog;
use App\Core\Models\User;

return [
    'values' => [
        'log_name' => [
            ActivityLogConstants::DEFAULT_LOG_NAME => 'História',
            ActivityLogConstants::LOG_AUDIT_LOG_NAME => 'Audit'
        ],
        'event' => [
            ActivityLogConstants::LOG_AUDIT_DOWNLOAD_LOG => 'Stiahnutie logu',
            ActivityLogConstants::LOG_AUDIT_SHOW_ENV_EVENT => 'Zobrazenie env',
            'created' => 'Vytvorenie záznamu',
            'updated' => 'Úprava záznamu',
            'deleted' => 'Záznam označený ako vymazaný',
            'restored' => 'Obnovenie záznamu',
            'force-deleted' => 'Vymazanie zázmamu',
        ],
        'description' => [
            ActivityLogConstants::LOG_AUDIT_DOWNLOAD_LOG => ':name si stiahol log :id',
            ActivityLogConstants::LOG_AUDIT_SHOW_ENV_EVENT => ':name si nechal zobraziť .ENV premenné',
            'created' => ':name vyvoril nový záznam',
            'updated' => ':name upravil záznam',
            'deleted' => ':name označil záznam za vymazaný',
            'restored' => ':name obnovil záznam',
            'force-deleted' => ':name vymazal záznam natrvalo',
        ]
    ],
    'models' => [
        DynamicConfig::class => [
            'title' => 'Konfigurácia',
            'values' => [
                'value' => 'Hodnota'
            ]
        ],
        ExceptionLog::class => [
            'title' => 'Chyba',
        ],
        InfoLog::class => [
            'title' => 'Log',
        ],
        RequestLog::class => [
            'title' => 'Prístup',
        ],
        ScheduleLog::class => [
            'title' => 'Scheduler',
        ],
        User::class => [
            'title' => 'Používateľ',
            'values' => [
                'account' => 'Účet',
                'email' => 'E-mail',
                'title_before' => 'Titul pred',
                'first_name' => 'Meno',
                'last_name' => 'Priezvisko',
                'title_after' => 'Titul za',
                'email_verified_at' => 'Autentifikovanie mailu'
            ]
        ],
    ]
];
