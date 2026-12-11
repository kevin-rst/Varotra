<?php

namespace app\controllers;
use flight\Engine;
use app\models\CustomerModel;
use app\models\OrderCollectionModel;
use app\models\AuditLogModel;
use app\services\CustomerValidator;
require_once __DIR__ . '/../utils/utils.php';

class CustomerController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function list()
    {
        $pdo = $this->app->db();
        $req = $this->app->request();

        $data = [
            'search_nom' => $req->query->search_nom ?? '',
            'search_email' => $req->query->search_email ?? '',
            'search_telephone' => $req->query->search_telephone ?? '',
            'search_adresse' => $req->query->search_adresse ?? '',
        ];

        $limit = 10;
        $page = max(1, (int) ($req->query->page ?? 1));

        $model = new CustomerModel($pdo);

        $totalCustomers = $model->countAll($data);
        $totalPages = (int) ceil($totalCustomers / $limit);
        $page = min($page, max(1, $totalPages));
        $offset = ($page - 1) * $limit;

        $customers = $model->findAll($data, $limit, $offset);

        init_session();
        $role = $_SESSION['user']['role'];

        $this->app->render($role . '/clients/liste', [
            'customers' => $customers,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalCustomers' => $totalCustomers,
            'filters' => $data,
        ]);
    }

    public function basculer($id)
    {
        $pdo = $this->app->db();
        $model = new CustomerModel($pdo);

        $customer = $model->findById($id);
        if (!$customer) {
            $errorController = new ErrorController($this->app);
            $errorController->notFound();
            return;
        }

        $model->switch($id);

        init_session();
        $role = $_SESSION['user']['role'];

        if ((int) $customer['actif'] === 1) {
            setFlash('success', 'Client désactivé avec succès.');
        } else {
            setFlash('success', 'Client activé avec succès.');
        }

        $this->app->redirect($role . '/clients');
    }

    public function show($id) 
    {
        $model = new CustomerModel($this->app->db());
        $orderCollectionModel = new OrderCollectionModel($this->app->db());

        $customer = $model->findById($id);
        
        if (!$customer) {
            $errorController = new ErrorController($this->app);
            $errorController->notFound();
            return;
        }

        $orderCollections = $orderCollectionModel->findByCustomerId($id);
        
        init_session();
        $role = $_SESSION['user']['role'];

        $this->app->render($role . '/clients/detail', [
            'client' => $customer,
            'orderCollections' => $orderCollections
        ]);
    }

    public function showForm($id = null)
    {
        init_session();
        $role = $_SESSION['user']['role'];

        if ($id) {
            $model = new CustomerModel($this->app->db());
            $customer = $model->findById($id);

            if (!$customer) {
                $errorController = new ErrorController($this->app);
                $errorController->notFound();
                return;
            }

            $this->app->render($role . '/clients/form', [
                'values' => $customer,
                'errors' => ['nom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''],
                'success' => false
            ]);
            return;
        }

        $this->app->render($role . '/clients/form', [
            'values' => [ 'id' => '', 'nom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''],
            'errors' => ['nom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''],
            'success' => false
        ]);
    }

    public function save()
    {
        $model = new CustomerModel($this->app->db());

        $request = $this->app->request();
        $input = [
            'id' => $request->data->id,
            'nom' => $request->data->nom,
            'email' => $request->data->email,
            'telephone' => $request->data->telephone,
            'adresse' => $request->data->adresse
        ];

        $res = CustomerValidator::validate($input);

        init_session();
        $role = $_SESSION['user']['role'];

        if ($res['ok']) {
            if ($res['values']['id']) {
                $model->updateWithLog($res['values'], $_SESSION['user']['id']);
                setFlash('success', 'Client mis à jour avec succès.');
            } else {
                $model->insertWithLog($res['values'], $_SESSION['user']['id']);
                setFlash('success', 'Client ajouté avec succès.');
            }

            $this->app->redirect('/' . $role . '/clients');
            return;
        }

        $this->app->render($role . '/clients/form', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }

    public function supprimer($id)
    {
        init_session();
        $pdo = $this->app->db();
        $model = new CustomerModel($pdo);
        $customer = $model->findById((int) $id);
        $model->deleteCustomer($id);

        $userId = isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
        if ($userId !== null) {
            $model->logSuppression($userId, (int) $id);
        }

        $auditLogModel = new AuditLogModel($pdo);
        $label = $customer ? " ({$customer['nom']})" : '';
        $auditLogModel->logAction($userId, "Suppression logique du client #{$id}{$label}");

        setFlash('success', 'Client déplacé dans la corbeille.');
        $role = $_SESSION['user']['role'];

        $this->app->redirect('/' . $role . '/clients');
    }

    public function trash()
    {
        $model = new CustomerModel($this->app->db());
        $customers = $model->getDeletedCustomers();

        $this->app->render('gestionnaire/clients/corbeille', [
            'customers' => $customers,
        ]);
    }

    public function restore($id)
    {
        init_session();
        $pdo = $this->app->db();
        $model = new CustomerModel($pdo);
        $customer = $model->findById((int) $id);
        $model->restoreCustomer((int) $id);

        $userId = isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
        $auditLogModel = new AuditLogModel($pdo);
        $label = $customer ? " ({$customer['nom']})" : '';
        $auditLogModel->logAction($userId, "Restauration du client #{$id}{$label}");

        setFlash('success', 'Client restauré avec succès.');
        $this->app->redirect('/gestionnaire/corbeille/clients');
    }
}