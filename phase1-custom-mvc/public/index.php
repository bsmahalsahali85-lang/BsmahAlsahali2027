<?php
declare(strict_types=1);

session_start();

require_once dirname(__DIR__) . '/app/Core/Helpers.php';

// Simple PSR-4 autoloader for App\ namespace (no external libraries)
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $file = dirname(__DIR__) . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Router;
use App\Controllers\BookController;
use App\Controllers\AuthController;

$router = new Router();

// Books CRUD routes
$router->get('/', [BookController::class, 'index']);
$router->get('/books', [BookController::class, 'index']);
$router->get('/books/create', [BookController::class, 'create']);
$router->post('/books/store', [BookController::class, 'store']);
$router->get('/books/{id}', [BookController::class, 'show']);
$router->get('/books/{id}/edit', [BookController::class, 'edit']);
$router->post('/books/{id}/update', [BookController::class, 'update']);
$router->post('/books/{id}/delete', [BookController::class, 'delete']);

// Authentication routes
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
