<?php

use yii\db\Connection;
use yii\mail\MailerInterface;
use yii\symfonymailer\Mailer;

return [
    'container' => [
        'singletons' => [
            MailerInterface::class => [
                'class' => Mailer::class,
                'viewPath' => '@common/mail',
            ],
        ],
    ],
    'components' => [
        'db' => [
            'class' => Connection::class,
            'dsn' => 'mysql:host=127.0.0.1;dbname=yii2advanced',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8mb4',
        ],
        'mailer' => MailerInterface::class,
    ],
];
