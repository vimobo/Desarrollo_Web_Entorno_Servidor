<?php

/** ARCHIVO DE ARRANQUE */
declare(strict_types=1);

use App\Core\Pages;
use App\Core\Router;
use Dotenv\Dotenv;

// Ruta absoluta a la raíz del proyecto (Tienda/)
define('BASE_PATH', dirname(__DIR__));

// Autoload de Composer: clases del proyecto y helpers.php
require BASE_PATH . '/vendor/autoload.php';

// Sesiones para el carrito y control de roles

session_start();

// Configuración
require BASE_PATH . '/config/config.php';
require BASE_PATH . '/config/routes.php';

//cargamos los secretos
$dotenv = Dotenv::createImmutable(BASE_PATH);
$dotenv->load();

// Manejador global de excepciones no capturadas
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    if (!headers_sent()) {
        http_response_code(500);
    }
    new Pages()->render('error/error500');
});

// Evalúa la URL y ejecuta el controlador asociado
Router::dispatch();

