<?php

namespace app\controllers;
use flight\Engine;
use app\services\Validator;
use app\models\UserModel;
use app\models\UserPreferenceModel;
use app\models\RoleModel;
use app\models\PasswordResetModel;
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
            $prefModel = new UserPreferenceModel($pdo);
            $_SESSION['user']['lang'] = $prefModel->getLanguageByUserId((int) $user['id']);
            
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
        $userModel = new UserModel($pdo);
        $resetModel = new PasswordResetModel($pdo);

        $req = $this->app->request();
        $email = trim((string) ($req->data->email ?? ''));
        $errors = ['email' => ''];
        $success = false;

        if ($email === '') {
            $errors = ['email' => "L'email est obligatoire."];
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors = ['email' => "Format d'adresse e-mail invalide."];
        } else {
            init_session();
            $maxRequests = 3;
            $windowMinutes = 15;
            $now = time();
            $windowStart = $now - ($windowMinutes * 60);

            $user = $userModel->getUserByEmail($email);

            $recentSessionAttempts = array_values(array_filter(
                $_SESSION['reset_rate'][$email] ?? [],
                fn($ts) => $ts >= $windowStart
            ));

            $isRateLimited = count($recentSessionAttempts) >= $maxRequests;
            if ($user && $resetModel->countRecentByUserId((int) $user['id'], $windowMinutes) >= $maxRequests) {
                $isRateLimited = true;
            }

            if ($isRateLimited) {
                $errors = ['email' => "Trop de demandes de réinitialisation. Veuillez patienter {$windowMinutes} minutes."];
            } else {
                $recentSessionAttempts[] = $now;
                $_SESSION['reset_rate'][$email] = $recentSessionAttempts;

                if ($user) {
                    $token = bin2hex(random_bytes(32));
                    $tokenHash = hash('sha256', $token);
                    $expiresAt = gmdate('Y-m-d H:i:s', $now + 1800);

                    $resetModel->create((int) $user['id'], $tokenHash, $expiresAt);

                    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
                    $resetUrl = $scheme . '://' . $host . BASE_URL . '/resetMdp?token=' . urlencode($token);

                    logSimulatedMail(
                        $email,
                        'Réinitialisation de votre mot de passe - Varotra',
                        "Bonjour,\n\nPour réinitialiser votre mot de passe, ouvrez ce lien (valable 30 minutes, usage unique) :\n{$resetUrl}"
                    );
                }

                $success = 'Si cette adresse e-mail est associée à un compte, un lien de réinitialisation a été envoyé.';
                $email = '';
            }
        }

        $this->app->render('auth/mail_form', [
            'values' => ['email' => $email],
            'errors' => $errors,
            'success' => $success,
        ]);
    }

    public function showMdpForm() {
        $pdo = $this->app->db();
        $resetModel = new PasswordResetModel($pdo);
        $token = trim((string) ($this->app->request()->query->token ?? ''));
        $check = $resetModel->validateToken($token);

        $this->app->render('auth/mdp_form', [
            'values' => ['password' => ''],
            'errors' => ['password' => ''],
            'token' => $token,
            'tokenError' => $check['ok'] ? '' : $check['error'],
            'success' => false,
        ]);
    }

    public function resetMdp() {
        $pdo = $this->app->db();
        $userModel = new UserModel($pdo);
        $resetModel = new PasswordResetModel($pdo);

        $req = $this->app->request();
        $token = trim((string) ($req->data->token ?? ''));
        $password = (string) ($req->data->password ?? '');

        $check = $resetModel->validateToken($token);
        if (!$check['ok']) {
            $this->app->render('auth/mdp_form', [
                'values' => ['password' => ''],
                'errors' => ['password' => ''],
                'token' => $token,
                'tokenError' => $check['error'],
                'success' => false,
            ]);
            return;
        }

        $res = Validator::validatePassword($password);

        if ($res['ok']) {
            $userId = (int) $check['row']['user_id'];
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $userModel->updatePasswordById($userId, $passwordHash);
            $resetModel->markAsUsed((int) $check['row']['id']);
            $resetModel->invalidateActiveForUser($userId);

            setFlash('success', 'Mot de passe réinitialisé avec succès.');
            $this->app->redirect('/login');
            return;
        }

        $this->app->render('auth/mdp_form', [
            'values' => ['password' => ''],
            'errors' => $res['errors'],
            'token' => $token,
            'tokenError' => '',
            'success' => false,
        ]);
    }
}