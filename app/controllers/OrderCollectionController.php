<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\models\OrderCollectionModel;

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
}
