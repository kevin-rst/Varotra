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

    public function list()
    {
        $pdo = $this->app->db();
        $req = $this->app->request();

        $data = [
            'search_nom' => $req->query->search_nom ?? '',
            'search_prix' => $req->query->search_prix ?? '',
            'search_category' => $req->query->search_category ?? '',
            'search_stock_min' => $req->query->search_stock_min ?? '',
            'search_stock_max' => $req->query->search_stock_max ?? '',
        ];

        $limit = 10;
        $page = max(1, (int) ($req->query->page ?? 1));

        $model = new ProductModel($pdo);

        $totalProducts = $model->countAll($data);
        $totalPages = (int) ceil($totalProducts / $limit);
        $page = min($page, max(1, $totalPages));
        $offset = ($page - 1) * $limit;

        $products = $model->findAll($data, $limit, $offset);

        init_session();
        $role = $_SESSION['user']['role'];

        $this->app->render($role . '/products/liste', [
            'products' => $products,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts,
            'filters' => $data,
        ]);
    }

    public function basculer($id)
    {
        $pdo = $this->app->db();
        $model = new ProductModel($pdo);
        $model->switch($id);

        init_session();
        $role = $_SESSION['user']['role'];

        $this->app->redirect($role . '/products');
    }
}