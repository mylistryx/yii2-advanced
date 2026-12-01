<?php

declare(strict_types=1);

use yii\gii\Module as GiiModule;

return [
    'bootstrap' => ['gii'],
    'modules' => [
        'gii' => GiiModule::class,
    ],
];
