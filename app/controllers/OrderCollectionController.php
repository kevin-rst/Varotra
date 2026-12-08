<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\models\OrderCollectionModel;
use app\services\OrderCollectionValidator;

class OrderCollectionController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function show($id)
    {
        $model = new OrderCollectionModel($this->app->db());
        $order = $model->findById($id);

        if (!$order) {
            $errorController = new ErrorController($this->app);
            $errorController->notFound();
            return;
        }

        $lines = $model->findLinesByOrderId($id);

        init_session();
        $role = $_SESSION['user']['role'] ?? 'visiteur';

        $this->app->render($role . '/commands/detail', [
            'order' => $order,
            'orderLines' => $lines,
        ]);
    }
  
    public function list()
    {
        $request = $this->app->request();
        $result = OrderCollectionValidator::validate([
            'search_customer_name' => $request->query->search_customer_name ?? '',
            'search_date_from' => $request->query->search_date_from ?? '',
            'search_date_to' => $request->query->search_date_to ?? '',
            'search_total_min' => $request->query->search_total_min ?? '',
            'search_total_max' => $request->query->search_total_max ?? '',
        ]);

        $limit = 10;
        $model = new OrderCollectionModel($this->app->db());
        $totalOrders = $model->countAll($result['values']);
        $totalPages = max(1, (int) ceil($totalOrders / $limit));
        $requestedPage = $request->query->page ?? '1';
        $requestedPage = is_scalar($requestedPage) && ctype_digit((string) $requestedPage)
            ? (int) $requestedPage
            : 1;
        $page = min(max(1, $requestedPage), $totalPages);
        $orders = $model->findAll($result['values'], $limit, ($page - 1) * $limit);

        init_session();
        $role = $_SESSION['user']['role'];
        $view = $role === 'utilisateur' ? 'utilisateur/commandes/liste' : 'gestionnaire/commands/liste';

        $this->app->render($view, [
            'orders' => $orders,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalOrders' => $totalOrders,
            'filters' => $result['values'],
            'errors' => $result['errors'],
        ]);
    }
}
