<?php

declare(strict_types=1);

use yii\symfonymailer\Message;

return [
    'id'         => 'app-frontend-tests',
    'components' => [
        'assetManager' => [
            'basePath' => dirname(__DIR__) . '/web/assets',
        ],
        'urlManager'   => [
            'showScriptName' => true,
        ],
        'request'      => [
            'cookieValidationKey' => 'test',
        ],
        'mailer'       => [
            'messageClass' => Message::class,
            'viewPath'     => '@common/mail',
        ],
    ],
];
