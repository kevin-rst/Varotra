<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\models\UserModel;
use app\models\UserPreferenceModel;
use app\models\EmailVerificationModel;
use app\models\NotificationModel;
use app\services\Validator;

class ProfileController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function index() 
    {
        init_session();

        $userModel = new UserModel($this->app->db());
        $prefModel = new UserPreferenceModel($this->app->db());

        $userId = (int) $_SESSION['user']['id'];
        $utilisateur = $userModel->findById($userId); 
        $preferences = $prefModel->getByUserId($userId);
        $_SESSION['user']['lang'] = $preferences['language'];

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/profiles/index', [
            'utilisateur' => $utilisateur,
            'preferences' => $preferences
        ]);
    }

    public function showForm($id) 
    {
        init_session();

        $userModel = new UserModel($this->app->db());
        $utilisateur = $userModel->findById($id);

        if (!$utilisateur) {
            $errorController = new ErrorController($this->app);
            $errorController->notFound();
            return;
        }

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/profiles/form', [
            'values' => ['id' => $utilisateur['id'], 'nom' => $utilisateur['nom'], 'email' => $utilisateur['email'], 'confirm_password' => ''],
            'errors' => ['nom' => '', 'email' => '', 'confirm_password' => ''],
            'success' => false
        ]);
    }

    public function showMdpForm($id)
    {
        init_session();

        $userModel = new UserModel($this->app->db());
        $utilisateur = $userModel->findById($id);

        if (!$utilisateur) {
            $errorController = new ErrorController($this->app);
            $errorController->notFound();
            return;
        }

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/profiles/mdp_form', [
            'values' => ['id' => $utilisateur['id'], 'current_password' => '', 'new_password' => '', 'confirm_new_password' => ''],
            'errors' => ['current_password' => '', 'new_password' => '', 'confirm_new_password' => ''],
            'success' => false
        ]);
    }

    public function save()
    {
        $userModel = new UserModel($this->app->db());

        $request = $this->app->request();
        $input = [
            'id' => $request->data->id,
            'nom' => $request->data->nom,
            'email' => $request->data->email,
            'confirm_password' => $request->data->confirm_password
        ];

        $res = Validator::validateProfile($input, $userModel);
        
        init_session();
        $role = $_SESSION['user']['role'];

        if ($res['ok']) {
            $userId = (int) $res['values']['id'];
            $currentUser = $userModel->findById($userId);

            if ($currentUser && $res['values']['email'] !== $currentUser['email']) {
                $userModel->setPendingEmail($userId, (string) $res['values']['nom'], (string) $res['values']['email']);
                $verificationModel = new EmailVerificationModel($this->app->db());
                EmailVerificationController::sendVerificationLink($verificationModel, $userId, (string) $res['values']['email'], true);
                setFlash('success', 'Nom mis à jour. Un lien de confirmation a été envoyé à votre nouvelle adresse ; votre ancienne adresse reste conservée jusqu’à confirmation.');
            } else {
                $userModel->updateProfile($res['values']);
                setFlash('success', 'Profil modifié avec succès.');
            }

            $this->app->redirect('/' . $role . '/profile');
            return;
        }

        $this->app->render($role . '/profiles/form', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }

    public function saveMdp()
    {
        $userModel = new UserModel($this->app->db());

        $request = $this->app->request();
        $input = [
            'id' => $request->data->id,
            'current_password' => $request->data->current_password,
            'new_password' => $request->data->new_password,
            'confirm_new_password' => $request->data->confirm_new_password
        ];

        $res = Validator::validateMdp($input, $userModel);
        
        init_session();
        $role = $_SESSION['user']['role'];

        if ($res['ok']) {
            $userModel->updatePasswordById($res['values']['id'], password_hash($res['values']['new_password'], PASSWORD_DEFAULT));

            setFlash('success', 'Mot de passe changé avec succès.');
            $this->app->redirect($role . '/profile');
            return;
        }

        $this->app->render($role . '/profiles/mdp_form', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }

    public function savePreferences()
    {
        init_session();

        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $role = (string) ($_SESSION['user']['role'] ?? 'utilisateur');
        $rawLang = strtolower(trim((string) ($this->app->request()->data->language ?? '')));

        if (!in_array($rawLang, UserPreferenceModel::SUPPORTED_LANGUAGES, true)) {
            setFlash('error', 'Langue sélectionnée invalide.');
            $this->app->redirect('/' . $role . '/profile');
            return;
        }

        $prefModel = new UserPreferenceModel($this->app->db());
        $prefModel->upsertLanguage($userId, $rawLang);
        $_SESSION['user']['lang'] = $rawLang;

        setFlash('success', 'Préférence de langue enregistrée.');
        $this->app->redirect('/' . $role . '/profile');
    }
}