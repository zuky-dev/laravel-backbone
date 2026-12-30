<?php

use App\Auth\Constants\AuthConstants;

return [
    // Keys used by Laravel itself
    'failed' => 'Vaše prihlasovacie údaje nie sú správne.',
    'password' => 'Zadané heslo nie je správne.',
    'throttle' => 'Príliš veľa pokusov o prihlásenie. Skúste to znova o :seconds s.',

    'rules' => [
        'email' => [
            'required' => 'Email musí byť vyplnený',
            'email' => 'Email musí byť validný',
            'unique' => 'Používateľ s daným emailom už existuje'
        ],
        'password' => [
            'required' => 'Heslo musí byť vyplnené',
            'min' => 'Heslo musí mať aspoň 6 znakov',
            'match_current_password' => 'Zadané heslo sa nezhoduje s heslom účtu'
        ],
        'passwordConfirm' => [
            'required_with' => 'Je potrebné heslo vyplniť znovu',
            'same' => 'Heslá sa nezhodujú'
        ],
        'account' => [
            'required' => 'Názov účtu musí byť vyplnený',
            'unique' => 'Používateľ s daným účtom už existuje'
        ]
    ],
    'alerts' => [
        'error' => [
            'login' => 'Vaše prihlasovacie údaje nie sú správne'
        ],
        'success' => [
            'register' => "Účet ':account' bol zaregistrovaný"
        ]
    ],
    'form' => [
        'login' => 'Prihlásenie',
        'register' => 'Registrácia',
        'account' => 'Účet',
        'email' => 'E-mail',
        'password' => 'Heslo',
        'passwordConfirm' => 'Heslo znovu',
        'remember' => 'Zapamätať prihlásenie',
        'loginButton' => 'Prihlásiť sa',
        'registerButton' => 'Registrovať sa',
        'logoutButton' => 'Odhlásiť sa'
    ],
    'roles' => [
        AuthConstants::ROLE_SUPERADMIN => 'Developer',
        AuthConstants::ROLE_ADMIN => 'Administrátor',
        AuthConstants::ROLE_USER => 'Používateľ',
        AuthConstants::ROLE_LOGWATCH => 'Prezerač logov'
    ]
];
