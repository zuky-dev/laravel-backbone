<?php

return [
    'dynamic-config' => [
        'index' => [
            'title' => 'Dynamické nastavenia',
            'columns' => [
                'code' => 'Identifikátor',
                'name' => 'Názov',
                'value' => 'Hodnota',
            ]
        ],
        'show' => [
            'title' => 'Nastavenie',
        ],
        'edit' => [
            'code' => 'Identifikátor',
            'name' => 'Názov',
            'default-value' => 'Predvolená hodnota',
            'value' => 'Hodnota',
            'types' => [
                'boolean' => [
                    'true' => 'Zapnúť',
                    'false' => 'Vypnúť'
                ]
            ],
            'notification' => 'Konfigurácia bola upravená',
            'rules' => [
                'label' => [
                    'required' => 'Názov musí byť vyplnený',
                ],
                'value' => [
                    'required' => 'Hodnota musí byť vyplnená',
                ],
            ]
        ],
    ],
    'env' => [
        'show' => [
            'title' => 'Prostredie',
            'locked-out' => 'Bol Vám znemožnený prístup do náhľadu prostredia, skúste to neskôr',
            'locked-out-till' => 'Pokus môžete zopakovať o:',
            'unlock' => 'Odomknúť',
            'unlock-till-text' => 'Relácia vyprší o:',
            'unlock-notification' => [
                'success' => 'Overenie úspešné',
                'error' => 'Overenie bolo neúspešné, Zostávajúci počet pokusov:',
                'lock' => 'Overenie bolo zamietnuté. Pokus možete zopakovať o:'
            ]
        ]
    ]
];
