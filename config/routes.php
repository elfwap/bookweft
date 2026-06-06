<?php
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return static function (RouteBuilder $routes) {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $routes) {
        // Home page
        $routes->connect('/', ['controller' => 'Pages', 'action' => 'home']);

        // Books routes
        $routes->get('/catalog', ['controller' => 'Books', 'action' => 'catalog']);
        $routes->get('/books/:id', ['controller' => 'Books', 'action' => 'view']);
        $routes->post('/books', ['controller' => 'Books', 'action' => 'create']);
        $routes->get('/books/:id/edit', ['controller' => 'Books', 'action' => 'edit']);
        $routes->patch('/books/:id', ['controller' => 'Books', 'action' => 'edit']);

        // Chapters routes
        $routes->get('/chapters/:id/read', ['controller' => 'Chapters', 'action' => 'read']);
        $routes->get('/chapters/:id/unlock', ['controller' => 'Chapters', 'action' => 'unlock']);
        $routes->post('/chapters/:id/purchase', ['controller' => 'Chapters', 'action' => 'purchaseChapter']);
        $routes->post('/books/:bookId/chapters', ['controller' => 'Chapters', 'action' => 'create']);
        $routes->get('/books/:bookId/chapters/create', ['controller' => 'Chapters', 'action' => 'create']);

        // Tokens routes
        $routes->get('/tokens/shop', ['controller' => 'Tokens', 'action' => 'shop']);
        $routes->post('/tokens/purchase', ['controller' => 'Tokens', 'action' => 'purchase']);
        $routes->post('/stripe-webhook', ['controller' => 'Tokens', 'action' => 'webhook']);
        $routes->get('/tokens/success', ['controller' => 'Tokens', 'action' => 'success']);
        $routes->get('/tokens/cancel', ['controller' => 'Tokens', 'action' => 'cancel']);
        $routes->get('/token-ledger', ['controller' => 'Tokens', 'action' => 'ledger']);

        // User routes
        $routes->post('/users/register', ['controller' => 'Users', 'action' => 'register']);
        $routes->get('/users/register', ['controller' => 'Users', 'action' => 'register']);
        $routes->post('/users/login', ['controller' => 'Users', 'action' => 'login']);
        $routes->get('/users/login', ['controller' => 'Users', 'action' => 'login']);
        $routes->get('/users/logout', ['controller' => 'Users', 'action' => 'logout']);
        $routes->get('/profile', ['controller' => 'Users', 'action' => 'profile']);

        // Admin routes
        $routes->prefix('admin', function (RouteBuilder $routes) {
            $routes->get('/dashboard', ['controller' => 'Admin', 'action' => 'dashboard']);
            $routes->get('/reports', ['controller' => 'Admin', 'action' => 'reports']);
            $routes->post('/reports/:id/resolve', ['controller' => 'Admin', 'action' => 'resolveReport']);
            $routes->get('/payouts', ['controller' => 'Admin', 'action' => 'payouts']);
            $routes->post('/payouts/:id/approve', ['controller' => 'Admin', 'action' => 'approvePayout']);
            $routes->get('/users', ['controller' => 'Admin', 'action' => 'users']);
            $routes->post('/users/:id/suspend', ['controller' => 'Admin', 'action' => 'suspendUser']);
            $routes->get('/settings', ['controller' => 'Admin', 'action' => 'settings']);
        });

        // Fallback for CakePHP built-in routes
        $routes->fallbacks(DashedRoute::class);
    });

    // Admin prefix routing
    $routes->prefix('admin', function (RouteBuilder $routes) {
        $routes->fallbacks(DashedRoute::class);
    });
};
