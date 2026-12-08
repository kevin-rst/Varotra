<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\models\ProductModel;
use app\models\CategoryModel;
use app\services\ProductValidator;

class ProductController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function show($id) 
    {
        $model = new ProductModel($this->app->db());
        $product = $model->findById($id);
        
        if (!$product) {
            $errorController = new ErrorController($this->app);
            $errorController->notFound();
            return;
        }

        init_session();
        $role = $_SESSION['user']['role'] ?? 'visiteur';

        $this->app->render($role . '/products/detail', [
            'product' => $product
        ]);
    }

    public function showForm($id = null)
    {
        init_session();
        $role = $_SESSION['user']['role'];

        $categoryModel = new CategoryModel($this->app->db());
        $categories = $categoryModel->findAll();

        if ($id) {
            $model = new ProductModel($this->app->db());
            $product = $model->findById($id);

            if (!$product) {
                $errorController = new ErrorController($this->app);
                $errorController->notFound();
                return;
            }

            $this->app->render($role . '/products/form', [
                'categories' => $categories,
                'values' => $product,
                'errors' => ['nom' => '', 'description' => '', 'prix_unitaire' => '', 'category_id' => ''],
                'success' => false
            ]);
            return;
        }

        $this->app->render($role . '/products/form', [
            'categories' => $categories,
            'values' => [ 'id' => '', 'nom' => '', 'description' => '', 'prix_unitaire' => '', 'category_id' => ''],
            'errors' => ['nom' => '', 'description' => '', 'prix_unitaire' => '', 'category_id' => ''],
            'success' => false
        ]);
    }

    public function save()
    {
        $model = new ProductModel($this->app->db());

        $request = $this->app->request();
        $input = [
            'id' => $request->data->id,
            'nom' => $request->data->nom,
            'description' => $request->data->description,
            'prix_unitaire' => $request->data->prix_unitaire,
            'category_id' => $request->data->category_id
        ];

        $res = ProductValidator::validate($input, $model);

        init_session();
        $role = $_SESSION['user']['role'];

        if ($res['ok']) {
            if ($res['values']['id']) {
                $model->updateWithLog($res['values'], $_SESSION['user']['id']);
                setFlash('success', 'Produit mis à jour avec succès.');
            } else {
                $model->insertWithLog($res['values'], $_SESSION['user']['id']);
                setFlash('success', 'Produit ajouté avec succès.');
            }

            $this->app->redirect('/' . $role . '/products');
            return;
        }

        $this->app->render($role . '/products/form', [
            'categories' => (new CategoryModel($this->app->db()))->findAll(),
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }
}