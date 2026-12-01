<?php

namespace frontend\controllers;

use common\components\controllers\WebController;
use frontend\forms\PasswordResetRequestForm;
use frontend\forms\ResetPasswordForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\mail\MailerInterface;
use yii\web\BadRequestHttpException;
use yii\web\Response;

final class PasswordResetController extends WebController
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionRequest(): Response
    {
        $model = new PasswordResetRequestForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $sent = $model->sendEmail(
                $this->mailer,
                Yii::$app->params['supportEmail'],
                Yii::$app->name,
            );

            if ($sent) {
                $this->success('Check your email for further instructions.');

                return $this->goHome();
            }

            $this->error('Sorry, we are unable to reset password for the provided email address.');
        }

        return $this->render('request', [
            'model' => $model,
        ]);
    }

    public function actionResetPassword(string $token): Response
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            $this->success('New password saved.');

            return $this->goHome();
        }

        return $this->render('reset', [
            'model' => $model,
        ]);
    }
}