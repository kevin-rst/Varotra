<?php

require_once __DIR__ . '/../utils/utils.php';

use app\controllers\HomeController;
use app\controllers\LoginController;
use app\controllers\RegisterController;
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
		$app->redirect('/login');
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

	$router->group('/utilisateur', function(Router $router) use ($app) {

		$router->get('', [HomeController::class, 'utilisateur']);
	});
	
	$router->get('/', function () use ($app) {
		$app->render('visiteur/index');
	});

	$router->group('/admin', function(Router $router) use ($app) {

		$router->get('', [HomeController::class, 'admin']);

	});
	// test autorisation
	$router->get('/login/@role', function ($role) use ($app) {
		init_session();

		$_SESSION['user'] = [
			'role' => $role
		];

		echo "Logged in as $role";
	});

	$router->get('/logout', function () use ($app) {
		init_session();
		session_destroy();

		$app->redirect('/');
	});

	$router->group('/admin', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('admin/index');
		});
	}, [AuthMiddleware::class, new RoleMiddleware($app, ['admin'])]);

	$router->group('/gestionnaire', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('gestionnaire/index');
		});
	}, [AuthMiddleware::class, new RoleMiddleware($app, ['gestionnaire'])]);

	$router->group('/utilisateur', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('utilisateur/index');
		});
	}, [AuthMiddleware::class, new RoleMiddleware($app, ['utilisateur'])]);

	$router->group('/visiteur', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('visiteur/index');
		});
	}, [AuthMiddleware::class, new RoleMiddleware($app, ['visiteur'])]);

}, [ SecurityHeadersMiddleware::class ]);