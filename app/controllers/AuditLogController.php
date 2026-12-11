<?php

namespace app\controllers;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\models\AuditLogModel;

class AuditLogController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function list()
    {
        $request = $this->app->request();

        $keyword = $request->query->keyword ?? '';
        $keyword = is_scalar($keyword) ? trim((string) $keyword) : '';

        $dateFromRaw = $request->query->date_from ?? date('Y-m-d\T00:00');
        $dateToRaw = $request->query->date_to ?? date('Y-m-d\TH:i');
        $dateFromRaw = is_scalar($dateFromRaw) ? trim((string) $dateFromRaw) : date('Y-m-d\T00:00');
        $dateToRaw = is_scalar($dateToRaw) ? trim((string) $dateToRaw) : date('Y-m-d\TH:i');

        $errors = ['keyword' => '', 'date_from' => '', 'date_to' => ''];

        $timestampFrom = strtotime(str_replace('T', ' ', $dateFromRaw));
        $timestampTo = strtotime(str_replace('T', ' ', $dateToRaw));

        if ($timestampFrom === false) {
            $errors['date_from'] = 'La date de début n\'est pas valide.';
            $timestampFrom = strtotime(date('Y-m-d 00:00:00'));
            $dateFromRaw = date('Y-m-d\T00:00');
        }

        if ($timestampTo === false) {
            $errors['date_to'] = 'La date de fin n\'est pas valide.';
            $timestampTo = strtotime(date('Y-m-d H:i:00'));
            $dateToRaw = date('Y-m-d\TH:i');
        }

        $dateFrom = date('Y-m-d H:i:s', $timestampFrom);
        $dateTo = date('Y-m-d H:i:s', $timestampTo);

        if ($timestampFrom > $timestampTo) {
            $errors['date_to'] = 'La date de fin doit être postérieure ou égale à la date de début.';
        }

        $limit = 10;
        $pageRaw = $request->query->page ?? '1';
        $page = is_scalar($pageRaw) && ctype_digit((string) $pageRaw)
            ? (int) $pageRaw
            : 1;

        $model = new AuditLogModel($this->app->db());
        $countResult = $model->findLogs($keyword, $dateFrom, $dateTo, 1, 0);
        $totalPages = max(1, (int) ceil($countResult['totalMatching'] / $limit));
        $page = min(max(1, $page), $totalPages);
        $result = $model->findLogs($keyword, $dateFrom, $dateTo, $limit, ($page - 1) * $limit);

        $this->app->render('admin/logs', [
            'logs' => $result['logs'],
            'totalLogs' => $model->countAll(),
            'totalMatching' => $result['totalMatching'],
            'page' => $page,
            'totalPages' => $totalPages,
            'filters' => [
                'keyword' => $keyword,
                'date_from' => $dateFromRaw,
                'date_to' => $dateToRaw,
            ],
            'errors' => $errors,
        ]);
    }
}
