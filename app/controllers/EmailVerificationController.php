<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\models\UserModel;
use app\models\EmailVerificationModel;

class EmailVerificationController
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public static function sendVerificationLink(
        EmailVerificationModel $verificationModel,
        int $userId,
        string $targetEmail,
        bool $isEmailChange = false
    ): void {
        $token = $verificationModel->issueToken($userId, $targetEmail, 86400);
        $verifyUrl = buildAppUrl('/verify-email?token=' . urlencode($token));

        $subject = $isEmailChange
            ? 'Confirmation de votre nouvelle adresse e-mail - Varotra'
            : 'Vérification de votre adresse e-mail - Varotra';

        $body = $isEmailChange
            ? "Bonjour,\n\nPour confirmer le changement vers cette nouvelle adresse e-mail, ouvrez ce lien (valable 24 heures, usage unique) :\n{$verifyUrl}"
            : "Bonjour,\n\nPour vérifier votre adresse e-mail et activer toutes les fonctionnalités de votre compte, ouvrez ce lien (valable 24 heures, usage unique) :\n{$verifyUrl}";

        logSimulatedMail($targetEmail, $subject, $body);
    }

    public function showNotice(): void
    {
        init_session();

        if (!isset($_SESSION['user']['id'])) {
            $this->app->redirect('/login');
            return;
        }

        $pdo = $this->app->db();
        $userModel = new UserModel($pdo);
        $user = $userModel->findById((int) $_SESSION['user']['id']);

        if (!$user) {
            $this->app->redirect('/login');
            return;
        }

        if (!empty($user['email_verified_at']) && empty($user['pending_email'])) {
            $role = $_SESSION['user']['role'] ?? 'utilisateur';
            $this->app->redirect('/' . $role);
            return;
        }

        $this->app->render('auth/verify_notice', [
            'user' => $user,
            'role' => $_SESSION['user']['role'] ?? 'utilisateur',
        ]);
    }

    public function resend(): void
    {
        init_session();

        if (!isset($_SESSION['user']['id'])) {
            $this->app->redirect('/login');
            return;
        }

        $pdo = $this->app->db();
        $userModel = new UserModel($pdo);
        $verificationModel = new EmailVerificationModel($pdo);

        $userId = (int) $_SESSION['user']['id'];
        $user = $userModel->findById($userId);

        if (!$user) {
            $this->app->redirect('/login');
            return;
        }

        $isEmailChange = !empty($user['pending_email']);
        $targetEmail = $isEmailChange ? $user['pending_email'] : $user['email'];

        if (!empty($user['email_verified_at']) && !$isEmailChange) {
            setFlash('success', 'Votre adresse e-mail est déjà vérifiée.');
            $role = $_SESSION['user']['role'] ?? 'utilisateur';
            $this->app->redirect('/' . $role);
            return;
        }

        if ($verificationModel->countRecentByUserId($userId, 15) >= 3) {
            setFlash('error', 'Trop de demandes de renvoi. Veuillez patienter 15 minutes.');
            $this->app->redirect('/email/verify-notice');
            return;
        }

        self::sendVerificationLink($verificationModel, $userId, $targetEmail, $isEmailChange);
        setFlash('success', 'Un nouveau lien de vérification a été envoyé à ' . $targetEmail . ' (voir app/log/mail.log).');
        $this->app->redirect('/email/verify-notice');
    }

    public function verify(): void
    {
        init_session();

        $pdo = $this->app->db();
        $userModel = new UserModel($pdo);
        $verificationModel = new EmailVerificationModel($pdo);

        $token = trim((string) ($this->app->request()->query->token ?? ''));
        $check = $verificationModel->validateToken($token);

        if (!$check['ok']) {
            $this->app->render('auth/verify_notice', [
                'user' => isset($_SESSION['user']['id']) ? $userModel->findById((int) $_SESSION['user']['id']) : null,
                'role' => $_SESSION['user']['role'] ?? 'utilisateur',
                'verifyError' => $check['error'],
            ]);
            return;
        }

        $row = $check['row'];
        $userId = (int) $row['user_id'];
        $user = $userModel->findById($userId);

        if (!$user) {
            $this->app->render('auth/verify_notice', [
                'user' => null,
                'role' => 'utilisateur',
                'verifyError' => 'Compte utilisateur introuvable.',
            ]);
            return;
        }

        $targetEmail = (string) $row['email'];

        if (!empty($user['pending_email']) && $user['pending_email'] === $targetEmail) {
            if ($userModel->emailExists($targetEmail, $userId)) {
                $this->app->render('auth/verify_notice', [
                    'user' => $user,
                    'role' => $_SESSION['user']['role'] ?? 'utilisateur',
                    'verifyError' => 'Cette adresse e-mail est déjà utilisée par un autre compte.',
                ]);
                return;
            }
            $userModel->confirmPendingEmail($userId, $targetEmail);
            $verificationModel->markAsUsed((int) $row['id']);
            $verificationModel->invalidateActiveForUser($userId);
            setFlash('success', 'Votre nouvelle adresse e-mail a été confirmée et mise à jour.');
        } elseif ($user['email'] === $targetEmail) {
            $userModel->markEmailVerified($userId);
            $verificationModel->markAsUsed((int) $row['id']);
            $verificationModel->invalidateActiveForUser($userId);
            setFlash('success', 'Votre adresse e-mail a été vérifiée avec succès.');
        } else {
            $this->app->render('auth/verify_notice', [
                'user' => $user,
                'role' => $_SESSION['user']['role'] ?? 'utilisateur',
                'verifyError' => 'Ce lien ne correspond plus à votre adresse en attente.',
            ]);
            return;
        }

        if (isset($_SESSION['user']['id']) && (int) $_SESSION['user']['id'] === $userId) {
            $role = $_SESSION['user']['role'] ?? 'utilisateur';
            $this->app->redirect('/' . $role . '/profile');
            return;
        }

        $this->app->redirect('/login');
    }
}
