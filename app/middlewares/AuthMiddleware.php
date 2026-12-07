<?php
declare(strict_types=1);

namespace app\middlewares;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\controllers\ErrorController;

class AuthMiddleware {
    protected Engine $app;

    public function __construct(Engine $app) 
    {
        $this->app = $app;
    }

    public function before(array $params): void 
    {
        init_session();

        if (!isset($_SESSION['user'])) {
            $errorController = new ErrorController($this->app);
            $errorController->unauthorized();
            exit;
        }
    }
}