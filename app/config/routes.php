<?php

use app\controllers\HomeController;
use app\controllers\LoginController;
use app\controllers\RegisterController;
use app\middlewares\SecurityHeadersMiddleware;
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

	$router->group('/admin', function(Router $router) use ($app) {

		$router->get('', [HomeController::class, 'admin']);

	});
}, [ SecurityHeadersMiddleware::class ]);