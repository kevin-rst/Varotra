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

        $lineFromRaw = $request->query->line_from ?? '';
        $lineToRaw = $request->query->line_to ?? '';

        $lineFromRaw = is_scalar($lineFromRaw) ? trim((string) $lineFromRaw) : '';
        $lineToRaw = is_scalar($lineToRaw) ? trim((string) $lineToRaw) : '';

        $errors = [
            'keyword' => '',
            'line_from' => '',
            'line_to' => '',
        ];

        $lineFrom = null;
        $lineTo = null;

        if ($lineFromRaw !== '') {
            if (!ctype_digit($lineFromRaw) || (int) $lineFromRaw < 1) {
                $errors['line_from'] = 'La ligne de début doit être un entier positif.';
                $lineFromRaw = '';
            } else {
                $lineFrom = (int) $lineFromRaw;
            }
        }

        if ($lineToRaw !== '') {
            if (!ctype_digit($lineToRaw) || (int) $lineToRaw < 1) {
                $errors['line_to'] = 'La ligne de fin doit être un entier positif.';
                $lineToRaw = '';
            } else {
                $lineTo = (int) $lineToRaw;
            }
        }

        if (
            $errors['line_from'] === ''
            && $errors['line_to'] === ''
            && $lineFrom !== null
            && $lineTo !== null
            && $lineFrom > $lineTo
        ) {
            $errors['line_to'] = 'La ligne de fin doit être supérieure ou égale à la ligne de début.';
            $lineTo = null;
            $lineToRaw = '';
        }

        $model = new AuditLogModel($this->app->db());
        $result = $model->findLogs($keyword, $lineFrom, $lineTo);

        $this->app->render('admin/logs', [
            'logs' => $result['logs'],
            'totalLogs' => $model->countAll(),
            'totalMatching' => $result['totalMatching'],
            'filters' => [
                'keyword' => $keyword,
                'line_from' => $lineFromRaw,
                'line_to' => $lineToRaw,
            ],
            'errors' => $errors,
        ]);
    }
}
