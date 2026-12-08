<?php

require_once __DIR__ . '/../utils/utils.php';

use app\controllers\HomeController;
use app\controllers\LoginController;
use app\controllers\RegisterController;
use app\controllers\CustomerController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		$app->redirect('/visiteur');
	});

	$router->get('/register', [ RegisterController::class, 'showRegister' ]);
	$router->post('/register', [ RegisterController::class, 'postRegister' ]);

	$router->get('/login', [ LoginController::class, 'showLogin' ]);
	$router->post('/login', [ LoginController::class, 'postLogin' ]);

	$router->get('/reset', [ LoginController::class, 'showMailForm' ]);
	$router->post('/reset', [ LoginController::class, 'reset' ]);

	$router->post('/resetMdp', [ LoginController::class, 'resetMdp' ]);
	$router->get('/resetMdp', [ LoginController::class, 'showMdpForm' ]);

	$router->get('/logout', [ LoginController::class, 'logout' ]);

	$router->group('/admin', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('admin/index');
		});
	}, [AuthMiddleware::class, new RoleMiddleware($app, ['admin'])]);

	$router->group('/gestionnaire', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('gestionnaire/index');
		});

		$router->group('/clients', function(Router $router) use ($app) {
			// $router->get("/@id", [CustomerController::class, 'show']);
			$router->get('', [CustomerController::class, 'list']);
			$router->get('/deactivate/@id', [CustomerController::class, 'basculer']);
			$router->get('/activate/@id', [CustomerController::class, 'basculer']);
		});
		
	}, [AuthMiddleware::class, new RoleMiddleware($app, ['gestionnaire'])]);

	$router->group('/utilisateur', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('utilisateur/index');
		});

		$router->group('/clients', function(Router $router) use ($app) {
			// $router->get("/@id", [CustomerController::class, 'show']);
			$router->get('', [CustomerController::class, 'list']);
			$router->get('/deactivate/@id', [CustomerController::class, 'basculer']);
			$router->get('/activate/@id', [CustomerController::class, 'basculer']);
		});

	}, [AuthMiddleware::class, new RoleMiddleware($app, ['utilisateur'])]);

	$router->group('/visiteur', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('visiteur/index');
		});
	});

}, [ SecurityHeadersMiddleware::class ]);