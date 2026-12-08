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
        $model = new CustomerModel($pdo);
        $customers = $model->findAll();

        init_session();
        $role = $_SESSION['user']['role'];

        $this->app->render($role . '/clients/liste', [
            'customers' => $customers,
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