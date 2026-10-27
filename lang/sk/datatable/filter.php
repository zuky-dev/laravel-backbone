<?php

use App\Core\Constants\Model\FilterConstants;

return [
    'title' => 'Filter',
    'submit' => 'Filtrovať',
    'reset' => 'Odstrániť filtrovanie',
    'clause' => [
        FilterConstants::TYPE_EQUALS => 'je rovné',
        FilterConstants::TYPE_NOT_EQUALS => 'nie je rovné',
        FilterConstants::TYPE_GT => 'je väčśie ako',
        FilterConstants::TYPE_GTE => 'je väčśie, alebo rovné ako',
        FilterConstants::TYPE_LT => 'je menšie ako',
        FilterConstants::TYPE_LTE => 'je menšie, alebo rovné ako',
        FilterConstants::TYPE_LIKE => 'je podobné',
        FilterConstants::TYPE_IN => 'je z',
        FilterConstants::TYPE_BETWEEN => 'je medzi'
    ]
];
