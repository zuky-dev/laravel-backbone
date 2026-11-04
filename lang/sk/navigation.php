<?php

use App\Auth\Constants\AuthConstants;

return [
    'admin' => [
        'group' => [
            AuthConstants::CAN_SUPERADMIN => 'Developer ',
            AuthConstants::CAN_ADMIN => 'Admin zóna',
            AuthConstants::CAN_LOGWATCH => 'Logy a chybové hlášky',
        ],
        'crud' => [
            'index' => 'Zobraziť',
            'create' => 'Vytvoriť'
        ],
        'dropdown' => [
            'users' => 'Používatelia',
            'exceptions' => 'Chybové hlášky',
            'info-logs' => 'Systémové správy',
            'request-logs' => 'Záznamy prístupov',
            'schedule-logs' => 'Záznamy schedulera',
            'activity-logs' => 'Záznamy aktivity',
            'dynamic-config' => 'Konfigurácia',
            'env' => 'Prostredie'
        ]
    ]
];
