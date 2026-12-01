<?php

namespace frontend\controllers;

use common\components\controllers\WebController;
use frontend\forms\ResendVerificationEmailForm;
use frontend\forms\SignupForm;
use frontend\forms\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\filters\AccessControl;
use yii\mail\MailerInterface;
use yii\web\BadRequestHttpException;
use yii\web\Response;

final class SignupController extends WebController
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only'  => ['index'],
                'rules' => [
                    [
                        'actions' => ['index'],
                        'allow'   => true,
                        'roles'   => ['?'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string|Response
    {
        $model = new SignupForm();

        $signed = $model->load(Yii::$app->request->post()) && $model->signup($this->mailer, Yii::$app->params['supportEmail'], Yii::$app->name);

        if ($signed) {
            $this->success('Thank you for registration. Please check your inbox for verification email.');
            return $this->goHome();
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    public function actionVerifyEmail(string $token): Response
    {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->verifyEmail()) {
            $this->success('Your email has been confirmed!');
            return $this->goHome();
        }

        $this->error('Sorry, we are unable to verify your account with provided token.');
        return $this->goHome();
    }

    public function actionResendVerificationEmail(): Response
    {
        $model = new ResendVerificationEmailForm();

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

            $this->error('Sorry, we are unable to resend verification email for the provided email address.');
        }

        return $this->render('resend', [
            'model' => $model,
        ]);
    }
}