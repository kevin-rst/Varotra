<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\models\CustomerModel;
use app\models\OrderCollectionModel;

class CustomerController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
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
}