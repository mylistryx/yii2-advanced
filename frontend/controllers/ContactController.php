<?php

namespace frontend\controllers;

use common\components\controllers\WebController;
use frontend\forms\ContactForm;
use Yii;
use yii\mail\MailerInterface;
use yii\web\Response;

final class ContactController extends WebController
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionIndex(): Response
    {
        $model = new ContactForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $sent = $model->sendEmail(
                $this->mailer,
                Yii::$app->params['adminEmail'],
                Yii::$app->params['senderEmail'],
                Yii::$app->params['senderName'],
            );

            if ($sent) {
                $this->success('Thank you for contacting us. We will respond to you as soon as possible.');
            } else {
                $this->error('There was an error sending your message.');
            }

            return $this->refresh();
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }
}