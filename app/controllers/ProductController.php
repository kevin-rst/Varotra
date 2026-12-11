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
                'errors' => ['nom' => '', 'description' => '', 'prix_unitaire' => '', 'category_id' => '', 'stock' => ''],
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
            'category_id' => $request->data->category_id,
            'stock' => $request->data->stock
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

        $product = $model->findById($id);
        if (!$product) {
            $errorController = new ErrorController($this->app);
            $errorController->notFound();
            return;
        }

        $model->switch($id);

        init_session();
        $role = $_SESSION['user']['role'];

        if ((int) $product['actif'] === 1) {
            setFlash('success', 'Produit désactivé avec succès.');
        } else {
            setFlash('success', 'Produit activé avec succès.');
        }

        $this->app->redirect($role . '/products');
    }

    public function supprimer($id)
    {
        init_session();
        $model = new ProductModel($this->app->db());
        $model->deleteProduct($id);

        if (isset($_SESSION['user']['id'])) {
            $model->logSuppression((int) $_SESSION['user']['id'], (int) $id);
        }

        setFlash('success', 'Produit déplacé dans la corbeille.');
        $role = $_SESSION['user']['role'];

        $this->app->redirect('/' . $role . '/products');
    }

    public function trash()
    {
        $model = new ProductModel($this->app->db());
        $products = $model->getDeletedProducts();

        $this->app->render('gestionnaire/products/corbeille', [
            'products' => $products,
        ]);
    }

    public function restore($id)
    {
        $model = new ProductModel($this->app->db());
        $model->restoreProduct((int) $id);

        setFlash('success', 'Produit restauré avec succès.');
        $this->app->redirect('/gestionnaire/corbeille/products');
    }
}