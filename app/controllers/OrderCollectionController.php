<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\models\OrderCollectionModel;
use app\models\OrderHistoryModel;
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
        $orderHistoryModel = new OrderHistoryModel($this->app->db());

        $order = $model->findById($id);

        if (!$order) {
            $errorController = new ErrorController($this->app);
            $errorController->notFound();
            return;
        }

        $order['most_recent_history'] = $orderHistoryModel->findMostRecentByOrderId((int) $id) ?: null;
        $orderHistory = $orderHistoryModel->findByOrderId((int) $id);
        $order['can_be_edited'] = $model->canBeEdited($order['most_recent_history']);
        $lines = $model->findLinesByOrderId($id);

        init_session();
        $role = $_SESSION['user']['role'] ?? 'visiteur';
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        $canEdit = $model->canUserEditOrder((int) $id, $userId, $role);

        $this->app->render($role . '/commands/detail', [
            'order' => $order,
            'orderLines' => $lines,
            'orderHistory' => $orderHistory,
            'canEdit' => $canEdit,
        ]);
    }

    public function showForm($id = null)
    {
        init_session();
        $role = $_SESSION['user']['role'] ?? 'visiteur';
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        $model = new OrderCollectionModel($this->app->db());
        $customers = $model->findCustomers();
        $products = $model->findProducts();

        if ($id !== null) {
            $id = (int) $id;
            $order = $model->findById($id);

            if (!$order) {
                (new ErrorController($this->app))->notFound();
                return;
            }

            if (!$model->canUserEditOrder($id, $userId, $role)) {
                (new ErrorController($this->app))->forbidden();
                return;
            }

            $lines = $model->findLinesByOrderId($id);
            $lineValues = [];
            foreach ($lines as $line) {
                $lineValues[] = [
                    'product_id' => (string) $line['product_id'],
                    'quantite' => (string) $line['quantite'],
                    'prix_unitaire' => (string) $line['prix_unitaire'],
                    'sous_total' => (string) $line['sous_total'],
                    'product_nom' => (string) $line['product_nom'],
                ];
            }

            $this->app->render($role . '/commands/form', [
                'customers' => $customers,
                'products' => $products,
                'values' => [
                    'id' => (string) $order['id'],
                    'customer_id' => (string) $order['customer_id'],
                    'date_commande' => date('Y-m-d\\TH:i', strtotime((string) $order['date_commande'])),
                    'date_livraison_prevue' => !empty($order['date_livraison_prevue'])
                        ? date('Y-m-d\\TH:i', strtotime((string) $order['date_livraison_prevue']))
                        : '',
                    'montant_total' => (string) $order['montant_total'],
                ],
                'errors' => ['customer_id' => '', 'date_commande' => '', 'date_livraison_prevue' => '', 'lines' => ''],
                'lineErrors' => [],
                'lineValues' => $lineValues,
            ]);
            return;
        }

        $this->app->render($role . '/commands/form', [
            'customers' => $customers,
            'products' => $products,
            'values' => [
                'id' => '',
                'customer_id' => '',
                'date_commande' => date('Y-m-d\\TH:i'),
                'date_livraison_prevue' => date('Y-m-d\\TH:i', strtotime('+3 days')),
                'montant_total' => '0.00',
            ],
            'errors' => ['customer_id' => '', 'date_commande' => '', 'date_livraison_prevue' => '', 'lines' => ''],
            'lineErrors' => [],
            'lineValues' => [],
        ]);
    }

    public function save()
    {
        init_session();
        $role = $_SESSION['user']['role'] ?? 'visiteur';
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        $model = new OrderCollectionModel($this->app->db());
        $request = $this->app->request();

        $rawLines = $request->data->lines ?? [];
        if (!is_array($rawLines)) {
            $rawLines = [];
        }

        $input = [
            'id' => $request->data->id ?? '',
            'customer_id' => $request->data->customer_id ?? '',
            'date_commande' => $request->data->date_commande ?? '',
            'date_livraison_prevue' => $request->data->date_livraison_prevue ?? '',
            'lines' => $rawLines,
        ];

        $existingLines = [];
        $orderId = (int) ($input['id'] ?? 0);
        if ($orderId > 0) {
            $order = $model->findById($orderId);
            if (!$order) {
                (new ErrorController($this->app))->notFound();
                return;
            }

            if (!$model->canUserEditOrder($orderId, $userId, $role)) {
                (new ErrorController($this->app))->forbidden();
                return;
            }

            $existingLines = $model->findLinesByOrderId($orderId);
        }

        $res = OrderCollectionValidator::validateForm($input, $model, $existingLines);

        if ($res['ok']) {
            if ($orderId > 0) {
                $model->updateWithLines($orderId, $res['values'], $res['lines'], $userId);
                setFlash('success', 'Commande modifiée avec succès.');
            } else {
                $model->insertWithLines($res['values'], $res['lines'], $userId);
                setFlash('success', 'Commande ajoutée avec succès.');
            }

            $this->app->redirect('/' . $role . '/commands');
            return;
        }

        $this->app->render($role . '/commands/form', [
            'customers' => $model->findCustomers(),
            'products' => $model->findProducts(),
            'values' => [
                'id' => (string) ($input['id'] ?? ''),
                'customer_id' => (string) ($res['values']['customer_id'] ?? ''),
                'date_commande' => (string) ($input['date_commande'] ?? ''),
                'date_livraison_prevue' => (string) ($input['date_livraison_prevue'] ?? ''),
                'montant_total' => number_format((float) ($res['values']['montant_total'] ?? 0), 2, '.', ''),
            ],
            'errors' => $res['errors'],
            'lineErrors' => $res['lineErrors'],
            'lineValues' => $res['lineValues'],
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

        $filters = $result['values'];
        $filters['overdue'] = ($request->query->overdue ?? '') === '1' ? '1' : '';

        $limit = 10;
        $model = new OrderCollectionModel($this->app->db());
        $totalOrders = $model->countAll($filters);
        $totalPages = max(1, (int) ceil($totalOrders / $limit));
        $requestedPage = $request->query->page ?? '1';
        $requestedPage = is_scalar($requestedPage) && ctype_digit((string) $requestedPage)
            ? (int) $requestedPage
            : 1;
        $page = min(max(1, $requestedPage), $totalPages);
        $orders = $model->findAll($filters, $limit, ($page - 1) * $limit);

        $orderHistoryModel = new OrderHistoryModel($this->app->db());
        foreach ($orders as &$order) {
            $mostRecentHistory = $orderHistoryModel->findMostRecentByOrderId((int) $order['id']);
            $order['most_recent_history'] = $mostRecentHistory ?: null;
            $order['can_be_edited'] = $model->canBeEdited($mostRecentHistory);
        }

        init_session();
        $role = $_SESSION['user']['role'];
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        foreach ($orders as &$order) {
            $order['can_edit'] = $model->canUserEditOrder((int) $order['id'], $userId, $role);
        }
        unset($order);

        $view = $role === 'utilisateur' ? 'utilisateur/commands/liste' : 'gestionnaire/commands/liste';

        $this->app->render($view, [
            'orders' => $orders,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalOrders' => $totalOrders,
            'filters' => $filters,
            'errors' => $result['errors'],
        ]);
    }

    public function validateOrder($id)
    {
        init_session();
        $role = $_SESSION['user']['role'];
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        $model = new OrderCollectionModel($this->app->db());
        $order = $model->findById((int) $id);

        if (!$order) {
            (new ErrorController($this->app))->notFound();
            return;
        }

        if (!$model->canUserEditOrder((int) $id, $userId, $role)) {
            (new ErrorController($this->app))->forbidden();
            return;
        }

        $model->validateOrder((int) $id, $userId);
        setFlash('success', 'Commande validée avec succès.');
        $this->app->redirect('/' . $role . '/commands');
    }

    public function cancelOrder($id)
    {
        init_session();
        $role = $_SESSION['user']['role'];
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        $model = new OrderCollectionModel($this->app->db());
        $order = $model->findById((int) $id);

        if (!$order) {
            (new ErrorController($this->app))->notFound();
            return;
        }

        if (!$model->canUserEditOrder((int) $id, $userId, $role)) {
            (new ErrorController($this->app))->forbidden();
            return;
        }

        $model->cancelOrder((int) $id, $userId);
        setFlash('success', 'Commande annulée avec succès.');
        $this->app->redirect('/' . $role . '/commands');
    }
}
