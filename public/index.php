<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/config.php';

use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Controllers\PostController;
use App\Core\Router;

$router = new Router();

$router->get( '/', function () {
    $controller = new HomeController();
    $controller->index();
} );

$router->get( '/category/{id}', function ( $path, $id ) {
    $controller = new CategoryController();
    $page       = (int) ( $_GET['page'] ?? 1 );
    $sort_by    = $_GET['sort'] ?? 'created_at';
    $sort_order = $_GET['order'] ?? 'DESC';
    $controller->show( $id, $page, $sort_by, $sort_order );
} );

$router->get( '/post/{id}', function ( $path, $id ) {
    $controller = new PostController();
    $controller->show( $id );
} );

$router->dispatch();
