<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// === PUBLICZNE (bez logowania) ===
$routes->get('/', 'AuthController::loginForm');
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');



// === CHRONIONE (wymagane logowanie) ===
$routes->group('', ['filter' => 'auth'], function($routes) {
    
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('search', 'SearchController::index');
    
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
    
    // Raporty (Zad. 15, 20)
    $routes->get('routes/(:num)/report', 'ReportsController::index/$1');
    $routes->get('routes/(:num)/export', 'ReportsController::export/$1');
    
    // Zdjęcia
    $routes->get('photos/upload', function() { return view('photos/upload'); });
    $routes->post('photos/upload', 'PhotosController::upload');
    $routes->get('photos/moderate', 'PhotosController::moderate');
    $routes->post('photos/(:num)/approve', 'PhotosController::approve/$1');
    $routes->post('photos/(:num)/reject', 'PhotosController::reject/$1');
    
    // === TRASY - CRUD (Zadania 2, 3, 12, 14) ===
    $routes->get('routes', 'RoutesController::index');
    $routes->get('routes/new', 'RoutesController::new');
    $routes->post('routes', 'RoutesController::create');              // POST /routes → create
    $routes->get('routes/(:num)/edit', 'RoutesController::edit/$1');  // GET /routes/5/edit
    $routes->post('routes/(:num)/delete', 'RoutesController::delete/$1'); // 👈 POST /routes/5/delete (UNIKALNY!)
    $routes->post('routes/(:num)', 'RoutesController::update/$1');    // POST /routes/5 → update
    
    // Punkty trasy
    $routes->get('routes/(:num)/checkpoints', 'CheckpointsController::index/$1');
    $routes->post('routes/(:num)/checkpoints', 'CheckpointsController::store/$1');
    $routes->post('checkpoints/(:num)/move-up', 'CheckpointsController::moveUp/$1');
    $routes->post('checkpoints/(:num)/move-down', 'CheckpointsController::moveDown/$1');
    
    // API wewnętrzne (bez filtra apiToken, tylko auth)
    $routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
        $routes->get('routes', 'RoutesController::index');
        $routes->get('routes/(:num)', 'RoutesController::show/$1');
        $routes->post('routes', 'RoutesController::create');
    });
    $routes->get('api/test', 'Api\TestController::hello');
});

// === ADMIN (tylko rola admin) ===
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {
    $routes->get('users', 'AdminController::users');
    $routes->get('stats', 'AdminController::stats');
});