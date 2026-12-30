<?php

return [
    'unknown' => 'Neznámy používateľ',
    'profile' => [
        'title' => 'Môj profil',
        'fullName' => 'Celé meno',
        'titleBefore' => 'Titul pred',
        'titleAfter' => 'Titul za',
        'firstName' => 'Meno',
        'lastName' => 'Priezvisko',
        'sessions' => [
            'title' => 'Aktívne prihlásenia',
            'form' => [
                'show' => 'Odhlásiť sa z relácií',
                'confirm' => 'Odhlásiť'
            ],
            'columns' => [
                'device' => 'Zariadenie',
                'ip' => 'IP adresa',
                'last-active' => 'Posledná aktivita',
                'current' => 'Toto zariadenie',
            ],
        ],
        'passwords' => [
            'title' => 'Zmena hesla',
            'form' => [
                'old' => 'Aktuálne heslo',
                'new' => 'Nové heslo',
                'newConfirm' => 'Nové heslo znova',
                'confirm' => 'Zmeniť heslo'
            ]
        ],
        'alerts' => [
            'emailPassword' => 'Pre zmenu emailovej adresy vyžadované aj zadanie Vášho hesla',
            'update' => 'Váš profil bol aktualizovaný',
            'sessions' => 'Boli ste úspešne odhlásený z ostatných relacií',
            'passwords' => 'Vaše heslo bolo úspešne zmenené'
        ]
    ],
    'index' => [
        'title' => 'Používatelia',
        'columns' => [
            'email-verified-at' => 'E-mail overený',
            'created-at' => 'Vytvorený',
            'updated-at' => 'Upravený',
            'deleted-at' => 'Zmazaný',
        ],
    ],
    'show' => [
        'title' => 'Používateľ',
    ],
    'create' => [
        'title' => 'Nový používateľ',
    ],
    'edit' => [
        'title' => 'Úprava používateľa',
        'password-hint' => 'Ak heslo nechcete meniť, nechajte pole prázdne',
    ],
];
