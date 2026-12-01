<?php

namespace common\components\user;

use common\models\Identity;
use yii\web\User;

class WebUser extends User
{
    public $identityClass = Identity::class;
    public $loginUrl = ['auth/login'];
    public $enableAutoLogin = true;
}