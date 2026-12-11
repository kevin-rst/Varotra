<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\services\Validator;
use app\models\UserModel;
use app\services\UserService;
use app\models\RoleModel;
use app\models\EmailVerificationModel;

class RegisterController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function showRegister()
    {
        $this->app->render('auth/register', [
            'values' => ['nom' => '', 'email' => ''],
            'errors' => ['password' => ''],
            'success' => false,
        ]);
    }

    public function postRegister()
    {
        $pdo = $this->app->db();
        $model = new UserModel($pdo);
        $rolemodel = new RoleModel($pdo);
        $service = new UserService($model);

        $req = $this->app->request();

        $input = [
            'nom' => $req->data->nom,
            'email' => $req->data->email,
            'password' => $req->data->password,
        ];

        $res = Validator::validateRegister($input, $model);

        if ($res['ok']) {
            $role = $rolemodel->getRoleByLibelle('utilisateur')['id'];
            $service->register($res['values'], (string)$input['password'], $role);

            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $user = $model->getUser($res['values']['nom']);
            $_SESSION['user']['id'] = $user['id'];
            $_SESSION['user']['role'] = 'utilisateur';

            $verificationModel = new EmailVerificationModel($pdo);
            EmailVerificationController::sendVerificationLink($verificationModel, (int) $user['id'], (string) $user['email'], false);

            setFlash('success', 'Inscription réussie. Un lien de vérification a été envoyé à votre adresse e-mail.');
            $this->app->redirect('/email/verify-notice');
            return;
        }

        $this->app->render('auth/register', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false,
        ]);
    }

}