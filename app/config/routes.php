<?php

use app\controllers\AuthController;
use app\controllers\CustomerController;
use app\controllers\DashboardController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

$router->group('', function(Router $router) use ($app) {

    // --- ROUTES PUBLIQUES ---
    $router->get('/', [ AuthController::class, 'loginForm' ]);
    $router->get('/login', [ AuthController::class, 'loginForm' ]);
    $router->post('/login', [ AuthController::class, 'login' ]);
    $router->get('/register', [ AuthController::class, 'registerForm' ]);
    $router->post('/register', [ AuthController::class, 'register' ]);
    $router->get('/logout', [ AuthController::class, 'logout' ]);
    
    // Erreurs
    $router->get('/404', function() use ($app) { $app->render('404'); });
    $router->get('/403', function() use ($app) { $app->render('403'); });

    // --- ROUTES PROTÉGÉES (Admin) ---
    $router->group('/admin', function(Router $router) use ($app) {
        
        // Dashboard
        $router->get('/dashboard', [ DashboardController::class, 'index' ]);

        // Clients
        $router->get('/customers', [ CustomerController::class, 'index' ]);
        $router->get('/customers/create', [ CustomerController::class, 'create' ]);
        $router->post('/customers/store', [ CustomerController::class, 'store' ]);
        $router->get('/customers/@id:[0-9]+', [ CustomerController::class, 'show' ]);
        $router->get('/customers/edit/@id:[0-9]+', [ CustomerController::class, 'edit' ]);
        $router->post('/customers/update/@id:[0-9]+', [ CustomerController::class, 'update' ]);
        $router->get('/customers/delete/@id:[0-9]+', [ CustomerController::class, 'delete' ]);

    }, [ AuthMiddleware::class ]);
	
}, [ SecurityHeadersMiddleware::class ]);