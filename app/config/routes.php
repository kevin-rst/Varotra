<?php

require_once __DIR__ . '/../utils/utils.php';

use app\controllers\HomeController;
use app\controllers\LoginController;
use app\controllers\RegisterController;
use app\controllers\ErrorController;
use app\controllers\CustomerController;
use app\controllers\ProfileController;
use app\controllers\ProductController;
use app\controllers\VisiteurController;
use app\controllers\OrderCollectionController;
use app\controllers\DashboardController;
use app\controllers\AuditLogController;
use app\controllers\AdminUserController;
use app\controllers\EmailVerificationController;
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

	$router->get('/verify-email', [ EmailVerificationController::class, 'verify' ]);
	$router->get('/email/verify-notice', [ EmailVerificationController::class, 'showNotice' ]);
	$router->post('/email/resend', [ EmailVerificationController::class, 'resend' ]);

	$router->get('/logout', [ LoginController::class, 'logout' ]);

	$router->group('/admin', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('admin/index');
		});
		$router->get('/dashboard', [DashboardController::class, 'admin']);
		$router->get('/logs', [AuditLogController::class, 'list']);

		$router->group('/users', function(Router $router) {
			$router->post('', [AdminUserController::class, 'save']);
			$router->get('/showForm', [AdminUserController::class, 'showForm']);
			$router->get('/showForm/@id', [AdminUserController::class, 'showForm']);
			$router->get('/deactivate/@id', [AdminUserController::class, 'deactivate']);
			$router->get('/activate/@id', [AdminUserController::class, 'activate']);
			$router->get('/@id', [AdminUserController::class, 'show']);
			$router->get('', [AdminUserController::class, 'list']);
		});

		$router->group('/profile', function(Router $router) {
			$router->get('', [ProfileController::class, 'index']);
			$router->get('/showForm/@id', [ProfileController::class, 'showForm']);
			$router->post('/save', [ProfileController::class, 'save']);
			$router->get('/showMdpForm/@id', [ProfileController::class, 'showMdpForm']);
			$router->post('/saveMdp', [ProfileController::class, 'saveMdp']);
			$router->post('/preferences', [ProfileController::class, 'savePreferences']);
		});
		
		$router->group('/logs', function(Router $router) {
			$router->get('', [AuditLogController::class, 'index']);
			$router->get('/show/@id', [AuditLogController::class, 'show']);
		});

	}, [AuthMiddleware::class, new RoleMiddleware($app, ['admin'])]);

	$router->group('/gestionnaire', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('gestionnaire/index');
		});
		$router->get('/dashboard', [DashboardController::class, 'gestionnaire']);

		$router->group('/clients', function(Router $router) use ($app) {
			$router->post('', [CustomerController::class, 'save']);
			$router->get('/showForm', [CustomerController::class, 'showForm']);
			$router->get('/showForm/@id', [CustomerController::class, 'showForm']);
			$router->get('/@id', [CustomerController::class, 'show']);
			$router->get('', [CustomerController::class, 'list']);
			$router->get('/deactivate/@id', [CustomerController::class, 'basculer']);
			$router->get('/activate/@id', [CustomerController::class, 'basculer']);
			$router->get('/delete/@id', [CustomerController::class, 'supprimer']);
		});

		$router->group('/profile', function(Router $router) {
			$router->get('', [ProfileController::class, 'index']);
			$router->get('/showForm/@id', [ProfileController::class, 'showForm']);
			$router->post('/save', [ProfileController::class, 'save']);
			$router->get('/showMdpForm/@id', [ProfileController::class, 'showMdpForm']);
			$router->post('/saveMdp', [ProfileController::class, 'saveMdp']);
			$router->post('/preferences', [ProfileController::class, 'savePreferences']);
		});

		$router->group('/products', function(Router $router) use ($app) {
			$router->post('', [ProductController::class, 'save']);
			$router->get('/showForm', [ProductController::class, 'showForm']);
			$router->get('/showForm/@id', [ProductController::class, 'showForm']);
			$router->get('/@id', [ProductController::class, 'show']);
			$router->get('', [ProductController::class, 'list']);
			$router->get('/deactivate/@id', [ProductController::class, 'basculer']);
			$router->get('/activate/@id', [ProductController::class, 'basculer']);
			$router->get('/delete/@id', [ProductController::class, 'supprimer']);
		});
    
		$router->group('/commands', function(Router $router) {
			$router->post('', [OrderCollectionController::class, 'save']);
			$router->get('/showForm', [OrderCollectionController::class, 'showForm']);
			$router->get('/showForm/@id', [OrderCollectionController::class, 'showForm']);
      		$router->get('/@id', [OrderCollectionController::class, 'show']);
			$router->get('', [OrderCollectionController::class, 'list']);
			$router->get('/cancel/@id', [OrderCollectionController::class, 'cancelOrder']);
			$router->get('/validate/@id', [OrderCollectionController::class, 'validateOrder']);
		});

		$router->group('/corbeille', function(Router $router) {
			$router->get('/clients', [CustomerController::class, 'trash']);
			$router->post('/clients/restore/@id', [CustomerController::class, 'restore']);
			$router->get('/products', [ProductController::class, 'trash']);
			$router->post('/products/restore/@id', [ProductController::class, 'restore']);
		});

	}, [AuthMiddleware::class, new RoleMiddleware($app, ['gestionnaire', 'admin'])]);

	$router->group('/utilisateur', function(Router $router) use ($app) {
		$router->get('', function () use ($app) {
			$app->render('utilisateur/index');
		});

		$router->group('/clients', function(Router $router) use ($app) {
			$router->post('', [CustomerController::class, 'save']);
			$router->get('/showForm', [CustomerController::class, 'showForm']);
			$router->get('/showForm/@id', [CustomerController::class, 'showForm']);
			$router->get('/@id', [CustomerController::class, 'show']);
			$router->get('', [CustomerController::class, 'list']);
			$router->get('/deactivate/@id', [CustomerController::class, 'basculer']);
			$router->get('/activate/@id', [CustomerController::class, 'basculer']);
			$router->get('/delete/@id', [CustomerController::class, 'supprimer']);
		});

		$router->group('/profile', function(Router $router) {
			$router->get('', [ProfileController::class, 'index']);
			$router->get('/showForm/@id', [ProfileController::class, 'showForm']);
			$router->post('/save', [ProfileController::class, 'save']);
			$router->get('/showMdpForm/@id', [ProfileController::class, 'showMdpForm']);
			$router->post('/saveMdp', [ProfileController::class, 'saveMdp']);
			$router->post('/preferences', [ProfileController::class, 'savePreferences']);
		});

		$router->group('/products', function(Router $router) use ($app) {
			$router->get('/@id', [ProductController::class, 'show']);
			$router->get('', [ProductController::class, 'list']);
			$router->get('/deactivate/@id', [ProductController::class, 'basculer']);
			$router->get('/activate/@id', [ProductController::class, 'basculer']);
			$router->get('/delete/@id', [ProductController::class, 'supprimer']);
		});

		$router->group('/commands', function(Router $router) {
			$router->post('', [OrderCollectionController::class, 'save']);
			$router->get('/showForm', [OrderCollectionController::class, 'showForm']);
			$router->get('/showForm/@id', [OrderCollectionController::class, 'showForm']);
     		$router->get('/@id', [OrderCollectionController::class, 'show']);
			$router->get('', [OrderCollectionController::class, 'list']);
			$router->get('/validate/@id', [OrderCollectionController::class, 'validateOrder']);
		});

	}, [AuthMiddleware::class, new RoleMiddleware($app, ['utilisateur', 'admin'])]);

	$router->group('/visiteur', function(Router $router) use ($app) {
		$router->get('', [VisiteurController::class, 'index']);

		$router->group('/products', function(Router $router) use ($app) {
			$router->get('/@id', [ProductController::class, 'show']);
			$router->get('', [ProductController::class, 'list']);
		});
	});

}, [ SecurityHeadersMiddleware::class ]);