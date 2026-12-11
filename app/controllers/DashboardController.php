<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use app\models\DashboardModel;
use DateTime;
use flight\Engine;

class DashboardController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function admin(): void
    {
        $model = new DashboardModel($this->app->db());
        $roleStatistics = $model->getUserStatistics();

        $this->app->render('admin/dashboard', [
            'roleStatistics' => $roleStatistics,
            'totalUsers' => array_sum(array_column($roleStatistics, 'total')),
            'activeUsers' => array_sum(array_column($roleStatistics, 'actifs')),
            'inactiveUsers' => array_sum(array_column($roleStatistics, 'inactifs')),
        ]);
    }

    public function gestionnaire(): void
    {
        $request = $this->app->request();
        [$dateFrom, $errorFrom] = $this->validateDate($request->query->date_from ?? '');
        [$dateTo, $errorTo] = $this->validateDate($request->query->date_to ?? '');

        if ($dateFrom !== '' && $dateTo !== '' && $dateFrom > $dateTo) {
            $dateTo = '';
            $errorTo = 'La date de fin doit être postérieure ou égale à la date de début.';
        }

        $model = new DashboardModel($this->app->db());
        $productOrderCounts = $model->getProductOrderCounts($dateFrom, $dateTo);
        $lowStockAlerts = $model->getLowStockAlerts();
        $overdueOrders = $model->getOverdueOrders();

        $this->app->render('gestionnaire/dashboard', [
            'statistics' => $model->getManagerStatistics(),
            'productOrderCounts' => $productOrderCounts,
            'lowStockAlerts' => $lowStockAlerts,
            'overdueOrders' => $overdueOrders,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'errors' => ['date_from' => $errorFrom, 'date_to' => $errorTo],
        ]);
    }

    private function validateDate($value): array
    {
        if (!is_scalar($value)) {
            return ['', 'La date est invalide.'];
        }

        $value = trim((string) $value);
        if ($value === '') {
            return ['', ''];
        }

        $date = DateTime::createFromFormat('!Y-m-d', $value);
        if ($date === false || $date->format('Y-m-d') !== $value) {
            return ['', 'La date est invalide.'];
        }

        return [$value, ''];
    }
}
