<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use app\models\RoleModel;
use app\models\UserModel;
use app\services\AdminUserValidator;
use app\services\UserService;
use flight\Engine;

class AdminUserController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function list()
    {
        $userModel = new UserModel($this->app->db());
        $roleModel = new RoleModel($this->app->db());
        $roles = $roleModel->findAssignableRoles();
        $request = $this->app->request();

        $result = AdminUserValidator::validateFilters([
            'search_nom' => $request->query->search_nom ?? '',
            'search_email' => $request->query->search_email ?? '',
            'search_role' => $request->query->search_role ?? '',
            'search_actif' => $request->query->search_actif ?? '',
        ], $roles);

        $limit = 10;
        $totalUsers = $userModel->countManagedUsers($result['values']);
        $totalPages = max(1, (int) ceil($totalUsers / $limit));
        $requestedPage = $request->query->page ?? '1';
        $requestedPage = is_scalar($requestedPage) && ctype_digit((string) $requestedPage)
            ? (int) $requestedPage
            : 1;
        $page = min(max(1, $requestedPage), $totalPages);
        $users = $userModel->findManagedUsers($result['values'], $limit, ($page - 1) * $limit);

        $this->app->render('admin/users/liste', [
            'users' => $users,
            'roles' => $roles,
            'filters' => $result['values'],
            'errors' => $result['errors'],
            'page' => $page,
            'totalPages' => $totalPages,
            'totalUsers' => $totalUsers,
        ]);
    }

    public function show($id)
    {
        $user = (new UserModel($this->app->db()))->findManagedById($id);
        if (!$user) {
            $this->notFound();
            return;
        }

        $this->app->render('admin/users/detail', ['user' => $user]);
    }

    public function showForm($id = null)
    {
        $userModel = new UserModel($this->app->db());
        $roles = (new RoleModel($this->app->db()))->findAssignableRoles();
        $isEdit = $id !== null;

        if ($isEdit) {
            $user = $userModel->findManagedById($id);
            if (!$user) {
                $this->notFound();
                return;
            }
            $values = $user;
        } else {
            $values = [
                'id' => '',
                'nom' => '',
                'email' => '',
                'role_id' => '',
                'password' => '',
                'confirm_password' => '',
            ];
        }

        $this->renderForm($values, $this->emptyErrors(), $roles);
    }

    public function save()
    {
        $request = $this->app->request();
        $input = [
            'id' => $request->data->id ?? '',
            'nom' => $request->data->nom ?? '',
            'email' => $request->data->email ?? '',
            'role_id' => $request->data->role_id ?? '',
            'password' => $request->data->password ?? '',
            'confirm_password' => $request->data->confirm_password ?? '',
        ];
        $rawId = $input['id'];
        $editing = $rawId !== '' && $rawId !== null;

        $userModel = new UserModel($this->app->db());
        $roles = (new RoleModel($this->app->db()))->findAssignableRoles();
        $result = AdminUserValidator::validate($input, $userModel, $editing);

        if ($result['ok']) {
            if ($editing) {
                $passwordHash = $result['values']['password'] === ''
                    ? null
                    : password_hash($result['values']['password'], PASSWORD_DEFAULT);

                if (!$userModel->updateManaged($result['values'], $passwordHash)) {
                    setFlash('error', 'La mise à jour de l’utilisateur a échoué.');
                    $this->app->redirect('/admin/users');
                    return;
                }

                setFlash('success', 'Utilisateur modifié avec succès.');
            } else {
                $service = new UserService($userModel);
                $service->register(
                    $result['values'],
                    $result['values']['password'],
                    $result['values']['role_id']
                );
                setFlash('success', 'Utilisateur ajouté avec succès.');
            }

            $this->app->redirect('/admin/users');
            return;
        }

        $this->renderForm(
            $result['values'],
            $result['errors'],
            $roles
        );
    }

    public function activate($id)
    {
        $this->setActive($id, true);
    }

    public function deactivate($id)
    {
        $this->setActive($id, false);
    }

    private function setActive($id, bool $active): void
    {
        $userModel = new UserModel($this->app->db());
        $user = $userModel->findManagedById($id);
        if (!$user) {
            $this->notFound();
            return;
        }

        if ((bool) $user['actif'] !== $active && !$userModel->setManagedActive((int) $id, $active)) {
            setFlash('error', 'La modification du statut de l’utilisateur a échoué.');
            $this->app->redirect('/admin/users');
            return;
        }

        setFlash('success', $active
            ? 'Utilisateur activé avec succès.'
            : 'Utilisateur désactivé avec succès.');
        $this->app->redirect('/admin/users');
    }

    private function renderForm(array $values, array $errors, array $roles): void
    {
        $this->app->render('admin/users/form', [
            'values' => $values,
            'errors' => $errors,
            'roles' => $roles,
        ]);
    }

    private function emptyErrors(): array
    {
        return [
            'id' => '',
            'nom' => '',
            'email' => '',
            'role_id' => '',
            'password' => '',
            'confirm_password' => '',
        ];
    }

    private function notFound(): void
    {
        (new ErrorController($this->app))->notFound();
    }
}
