<?php

declare(strict_types = 1);

// ----------------------------------------------------------
// SET CODE UP
// ----------------------------------------------------------

define('BASE_PATH', __DIR__ . '/../');


require_once BASE_PATH . '/autoloader.php';
require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . 'src/Core/helpers.php';
require_once BASE_PATH . '/config/routes.php';
require BASE_PATH . '/config/database.php'; // nuevo

require BASE_PATH . 'pruebas/databaseConnection.php';

/*
use Core\Router;

Router::dispatch();


set_exception_handler(function (Throwable $e): void {
    error_log((string) $e); // el detalle, solo al log
    http_response_code(500);
    //new Core\Pages()->render('error/error500'); // el usuario ve un mensaje genérico
});
*/