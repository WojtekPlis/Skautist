<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
    // Profil & Token (Zad. 9)
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/regenerate', 'ProfileController::regenerateToken');

    // Talie i Karty (Zad. 6)
    $routes->get('decks', 'DecksController::index');
    $routes->post('decks', 'DecksController::create');
    $routes->get('decks/(:num)/cards', 'DecksController::cards/$1');
    $routes->post('decks/(:num)/cards', 'DecksController::addCard/$1');
    $routes->post('cards/(:num)/delete', 'DecksController::deleteCard/$1');

    // Zadania (Zad. 5)
    $routes->post('checkpoints/(:num)/tasks', 'TasksController::create/$1');

    // Sesje gry (Zad. 10)
    $routes->get('sessions/new', 'GameSessionsController::new');
    $routes->post('sessions', 'GameSessionsController::create');
$routes->get('profile', 'ProfileController::index');
$routes->post('profile/regenerate', 'ProfileController::regenerateToken');
$routes->get('debug', 'DebugController::test');
$routes->post('test-post', 'TestPostController::debug');
$routes->get('test', 'TestController::index');
$routes->get('/', 'AuthController::loginForm');
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->post('checkpoints/(:num)/tasks', 'TasksController::create/$1');
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('photos/upload', function() { return view('photos/upload'); });
    $routes->get('routes', 'RoutesController::index');
    $routes->get('routes/new', 'RoutesController::new');
    $routes->post('routes', 'RoutesController::create');
    $routes->get('routes/(:num)/edit', 'RoutesController::edit/$1');
    $routes->post('routes/(:num)', 'RoutesController::update/$1');

    $routes->get('routes/(:num)/checkpoints', 'CheckpointsController::index/$1');
    $routes->post('routes/(:num)/checkpoints', 'CheckpointsController::store/$1');
    $routes->post('checkpoints/(:num)/move-up', 'CheckpointsController::moveUp/$1');
    $routes->post('checkpoints/(:num)/move-down', 'CheckpointsController::moveDown/$1');

    $routes->post('photos/upload', 'PhotosController::upload');
    $routes->get('photos/moderate', 'PhotosController::moderate');
    $routes->post('photos/(:num)/approve', 'PhotosController::approve/$1');
    $routes->post('photos/(:num)/reject', 'PhotosController::reject/$1');
});

$routes->group('api', ['filter' => 'apiToken'], function($routes) {
    $routes->get('routes', 'Api\RoutesController::index');
    $routes->get('routes/(:num)', 'Api\RoutesController::show/$1');
    $routes->post('routes', 'Api\RoutesController::create');
});
