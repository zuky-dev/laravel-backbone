<?php

return [
    'title' => 'Activity',
    'close' => 'Close',
    'changes_count' => '{1} :count change|[2,*] :count changes',
    'log_names' => [
        'history' => 'History',
        'log-audit' => 'Audit',
    ],
    'events' => [
        'created' => 'Record created',
        'updated' => 'Record updated',
        'deleted' => 'Record marked as deleted',
        'restored' => 'Record restored',
        'force-deleted' => 'Record deleted',
        'download-log' => 'Log downloaded',
        'show-env' => '.env displayed',
        'user-switch-start' => 'Switch to a user',
        'user-switch-stop' => 'End of the switch',
    ],
    'descriptions' => [
        'created' => ':name created a new record',
        'updated' => ':name updated the record',
        'deleted' => ':name marked the record as deleted',
        'restored' => ':name restored the record',
        'force-deleted' => ':name deleted the record permanently',
        'download-log' => ':name downloaded the log :id',
        'show-env' => ':name displayed the .env variables',
        'user-switch-start' => ':name switched to the user :id',
        'user-switch-stop' => ':name ended the switch to the user :id',
    ],
];
