<?php

namespace app\controllers;
use flight\Engine;
use app\services\Validator;
use app\models\UserModel;
use app\models\RoleModel;
use app\models\AuditLogModel;
require_once __DIR__ . '/../utils/utils.php';

class LoginController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function showLogin() 
    {
        $this->app->render('auth/login', [
            'values' => ['email' => ''],
            'errors' => ['password' => ''],
            'success' => false,
        ]);
    }

    public function postLogin()
    {
        $pdo = $this->app->db();
        $model = new UserModel($pdo);
        $rolemodel = new RoleModel($pdo);
        $auditLogModel = new AuditLogModel($pdo);

        $req = $this->app->request();

        $input = [
            'email' => $req->data->email,
            'password' => $req->data->password,
        ];

        $res = Validator::validateLogin($input, $model);

        if ($res['ok']) {
            $role = $rolemodel->getRoleByLibelle('utilisateur')['id'];

            init_session();

            $user = $model->getUserByEmail($res['values']['email']);
            $_SESSION['user']['id'] = $user['id'];
            
            if ($user['role_id'] == $role) {
                $url = '/utilisateur';
                $_SESSION['user']['role'] = 'utilisateur';
            } else if ($user['role_id'] == $rolemodel->getRoleByLibelle('admin')['id']) {
                $url = '/admin';
                $_SESSION['user']['role'] = 'admin';
            } else if ($user['role_id'] == $rolemodel->getRoleByLibelle('gestionnaire')['id']) {
                $url = '/gestionnaire';
                $_SESSION['user']['role'] = 'gestionnaire';
            } else {
                $url = '/visiteur';
            }

            setFlash('success', 'Connexion réussie.');
            $this->app->redirect($url);
            return;
        }

        $attemptedUser = $model->getUserByEmail((string) $input['email']);
        $attemptedUserId = $attemptedUser ? (int) $attemptedUser['id'] : null;

        (new AuditLogModel($pdo))->logFailedLogin($attemptedUserId, (string) $input['email']);

        $this->app->render('auth/login', [
            'values' => ['email' => $input['email']],
            'errors' => $res['errors'],
            'success' => false,
        ]);
    }

    public function logout() {
		init_session();
		session_destroy();

        setFlash('success', 'Déconnexion réussie.');
		$this->app->redirect('/');
	}

    public function showMailForm() {
        $this->app->render('auth/mail_form', [
            'values' => ['email' => ''],
            'errors' => ['email' => ''],
            'success' => false,
        ]);
    }

    public function reset() {
        $pdo = $this->app->db();
        $model = new UserModel($pdo);

        $req = $this->app->request();
        $email = trim((string) ($req->data->email ?? ''));

        if ($email === '') {
            $errors = ['email' => "L'email est obligatoire."];
            $values = ['email' => ''];
        } elseif (!$model->emailExists($email)) {
            $errors = ['email' => "Vérifiez l'email."];
            $values = ['email' => $email];
        } else {
            init_session();

            $_SESSION['reset_email'] = $email;
            $this->app->redirect('/resetMdp');
            return;
        }

        $this->app->render('auth/mail_form', [
            'values' => $values,
            'errors' => $errors,
            'success' => false,
        ]);
    }

    public function showMdpForm() {
        $this->app->render('auth/mdp_form', [
            'values' => ['password' => ''],
            'errors' => ['password' => ''],
            'success' => false,
        ]);
    }

    public function resetMdp() {
        $pdo = $this->app->db();
        $model = new UserModel($pdo);

        $req = $this->app->request();
        $password = (string) ($req->data->password ?? '');

        $res = Validator::validatePassword($password);

        if ($res['ok']) {
            init_session();    

            if (!isset($_SESSION['reset_email'])) {
                $this->app->redirect('/reset');
                return;
            }
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $model->updatePassword($_SESSION['reset_email'], $passwordHash);

            session_destroy();
            setFlash('success', 'Mot de passe réinitialisé avec succès.');
            $this->app->redirect('/login');
            return;
        }

        $this->app->render('auth/mdp_form', [
            'values' => ['password' => ''],
            'errors' => $res['errors'],
            'success' => false,
        ]);
    }
}