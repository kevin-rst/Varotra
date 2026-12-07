<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\models\CustomerModel;
use app\models\OrderCollectionModel;
use app\services\CustomerValidator;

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
}