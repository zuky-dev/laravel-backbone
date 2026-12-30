<?php

return [
    'title' => 'Aktivita',
    'close' => 'Zavrieť',
    'changes_count' => '{1} :count zmena|[2,4] :count zmeny|[5,*] :count zmien',
    'log_names' => [
        'history' => 'História',
        'log-audit' => 'Audit',
    ],
    'events' => [
        'created' => 'Vytvorenie záznamu',
        'updated' => 'Úprava záznamu',
        'deleted' => 'Záznam označený ako vymazaný',
        'restored' => 'Obnovenie záznamu',
        'force-deleted' => 'Vymazanie záznamu',
        'download-log' => 'Stiahnutie logu',
        'show-env' => 'Zobrazenie .env',
        'user-switch-start' => 'Prepnutie na používateľa',
        'user-switch-stop' => 'Ukončenie prepnutia',
    ],
    'descriptions' => [
        'created' => ':name vytvoril nový záznam',
        'updated' => ':name upravil záznam',
        'deleted' => ':name označil záznam za vymazaný',
        'restored' => ':name obnovil záznam',
        'force-deleted' => ':name vymazal záznam natrvalo',
        'download-log' => ':name si stiahol log :id',
        'show-env' => ':name si nechal zobraziť .env premenné',
        'user-switch-start' => ':name sa prepol na používateľa :id',
        'user-switch-stop' => ':name ukončil prepnutie na používateľa :id',
    ],
];
