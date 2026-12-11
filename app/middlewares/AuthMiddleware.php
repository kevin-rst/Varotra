<?php
declare(strict_types=1);

namespace app\middlewares;

require_once __DIR__ . '/../utils/utils.php';

use flight\Engine;
use app\controllers\ErrorController;
use app\models\UserModel;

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

        $userModel = new UserModel($this->app->db());
        if (!$userModel->isEmailVerified((int) $_SESSION['user']['id'])) {
            $url = (string) ($this->app->request()->url ?? '');
            if (!preg_match('#^/(admin|gestionnaire|utilisateur)/profile(/|$)#', $url)) {
                setFlash('warning', 'Veuillez vérifier votre adresse e-mail pour accéder à cette fonctionnalité.');
                $this->app->redirect('/email/verify-notice');
                exit;
            }
        }
    }
}