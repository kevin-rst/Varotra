<?php

namespace app\controllers;
use flight\Engine;
use app\models\CustomerModel;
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

        $limit = 1;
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
        $model->switch($id);

        init_session();
        $role = $_SESSION['user']['role'];

        $this->app->redirect($role . '/clients');
    }
}