<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\models\ProductModel;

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
}