<?php
declare(strict_types=1);

namespace app\middlewares;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\controllers\ErrorController;

class RoleMiddleware {
    protected Engine $app;
    protected array $authorizedRoles;

    public function __construct(Engine $app, array $authorizedRoles = []) 
    {
        $this->app = $app;
        $this->authorizedRoles = $authorizedRoles;
    }

    public function before(array $params): void 
    {
        init_session();

        $role = $_SESSION['user']['role'] ?? null;

        if (!in_array($role, $this->authorizedRoles, true)) {
            $errorController = new ErrorController($this->app);
            $errorController->forbidden();
            exit;
        }
    }
}