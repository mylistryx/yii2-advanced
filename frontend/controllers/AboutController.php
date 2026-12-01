<?php

namespace frontend\controllers;

use common\components\controllers\WebController;
use yii\web\Response;

final class AboutController extends WebController
{
    public function actionIndex(): Response
    {
        return $this->render('index');
    }

}