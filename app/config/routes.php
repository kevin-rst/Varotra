<?php

require_once __DIR__ . '/../utils/utils.php';

use app\controllers\PanneController;
use app\controllers\TrajetController;
use app\controllers\VehicleController;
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

	$router->get('/', function () use ($app) {
		$app->render('index');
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

	$router->get('/auth', function () use ($app) {
		echo "You're authenticated!";
	})->addMiddleware(AuthMiddleware::class);

	$router->get('/admin', function () use ($app) {
		echo "Welcome, admin!";
	})->addMiddleware([AuthMiddleware::class, new RoleMiddleware($app, ['admin'])]);

	$router->get('/utilisateur', function () use ($app) {
		echo "Welcome, utilisateur!";
	})->addMiddleware([AuthMiddleware::class, new RoleMiddleware($app, ['admin', 'utilisateur'])]);

}, [ SecurityHeadersMiddleware::class ]);