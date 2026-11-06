<?php

return [
    'exceptions' => [
        'index' => [
            'title' => 'Chybové hlášky',
            'columns' => [
                'uuid' => 'Uuid',
                'message' => 'Hláška',
                'commit' => 'Commit',
                'thrown-at' => 'Vytvorená',
            ],
            'filter' => [
                'thrown-between' => 'Vytvorené medzi',
            ]
        ],
        'show' => [
            'title' => 'Chyba',
            'download' => 'Stiahnuť log',
            'location' => [
                'title' => 'Snippet'
            ],
            'trace' => [
                'title' => 'Trasa'
            ],
            'info' => [
                'title' => 'Informácie',
                'time' => 'Čas chyby',
                'git' => 'Git branch@commit',
                'env' => 'Prostredie',
                'debug' => 'Debugging mód'
            ],
            'request' => [
                'title' => 'Dopyt a Parametre',
                'method' => 'Metóda',
                'uri' => 'Uri',
                'user' => [
                    'title' => 'Používateľ',
                    'model' => 'Model a Id',
                    'name' => 'Meno',
                    'email' => 'E-mail',
                    'not-logged' => 'Neprihlásený'
                ],
                'payload' => 'Parametre',
            ]
        ]
    ],
    'info-logs' => [
        'index' => [
            'title' => 'Systémové správy',
            'columns' => [
                'uuid' => 'Uuid',
                'severity' => 'Dôležitosť',
                'message' => 'Správa',
                'created-at' => 'Vytvorená',
            ],
            'filter' => [
                'created-between' => 'Vytvorené medzi',
                'severity' => [
                    'title' => 'Dôležitosť',
                    'debug' => 'Debug',
                    'info' => 'Info',
                    'notice' => 'Notice',
                    'warning' => 'Warning',
                    'error' => 'Error',
                    'critical' => 'Critical',
                    'alert' => 'Alert',
                    'emergency' => 'Emergency'
                ]
            ]
        ],
        'show' => [
            'title' => 'Správa',
            'download' => 'Stiahnuť log',
            'info' => [
                'title' => 'Informácie',
                'time' => 'Čas chyby',
                'git' => 'Git branch@commit',
                'env' => 'Prostredie',
                'debug' => 'Debugging mód'
            ],
            'request' => [
                'title' => 'Dopyt a Parametre',
                'method' => 'Metóda',
                'uri' => 'Uri',
                'user' => [
                    'title' => 'Používateľ',
                    'model' => 'Model a Id',
                    'name' => 'Meno',
                    'email' => 'E-mail',
                    'not-logged' => 'Neprihlásený'
                ],
                'payload' => 'Parametre',
            ]
        ]
    ],
    'access-logs' => [
        'index' => [
            'title' => 'Záznamy prístupov',
            'columns' => [
                'uuid' => 'Uuid',
                'ip-address' => 'Ip adresa',
                'response-status' => 'Kód',
                'method' => 'Metóda',
                'uri' => 'Uri',
                'user' => 'Používateľ',
                'created-at' => 'Zaznamenané',
            ],
            'filter' => [
                'created-between' => 'Zaznamenané medzi',
            ]
        ],
        'show' => [
            'title' => 'Prístup',
            'download' => 'Stiahnuť log',
            'info' => [
                'title' => 'Informácie',
                'time' => 'Čas',
                'git' => 'Git branch@commit',
                'env' => 'Prostredie',
                'debug' => 'Debugging mód'
            ],
            'request' => [
                'title' => 'Dopyt a Parametre',
                'ip-address' => 'Ip adresa',
                'user' => [
                    'title' => 'Používateľ',
                    'model' => 'Model a Id',
                    'name' => 'Meno',
                    'email' => 'E-mail',
                    'not-logged' => 'Neprihlásený'
                ],
                'payload' => 'Parametre',
            ]
        ]
    ],
    'schedule-logs' => [
        'index' => [
            'title' => 'Záznamy schedulera',
            'columns' => [
                'command' => 'Príkaz',
                'expression' => 'Nastavenie',
                'commit' => 'Commit',
                'created-at' => 'Spustenie',
            ],
            'filter' => [
                'created-between' => 'Vytvorené medzi',
            ]
        ],
    ],
    'activity-logs' => [
        'index' => [
            'title' => 'Záznamy aktivity',
            'columns' => [
                'log-name' => 'Typ',
                'subject' => 'Model',
                'event' => 'Akcia',
                'description' => 'Popis',
                'causer' => 'Osoba',
                'changes' => 'Zmeny',
                'properties' => 'Ďalšie údaje',
                'created-at' => 'Zaznamenané',
            ],
            'filter' => [
                'created-between' => 'Vytvorené medzi',
                'log-name' => 'Typ',
                'event' => 'Akcia',
                'subject-type' => 'Typ modelu',
                'subject-id' => 'Id modelu',
                'causer-id' => 'Osoba',
            ]
        ],
        'glance' => [
            'title' => 'Aktivita'
        ]
    ],
];
