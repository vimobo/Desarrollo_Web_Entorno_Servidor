<?php
/** LISTA BLANCA DE RUTAS: solo las URLs registradas aquí son accesibles */

use App\Controllers\LibroController;
use App\Controllers\ProductoController;
use App\Core\Pages;
use App\Core\Router;

// Raíz: comprobación del entorno (ya hecho, no forma parte del examen)
Router::add('get', '/', function () {
    new Pages()->render('inicio');
});
// La raíz lleva al catálogo
/* descomenta cuando esté terminado
Router::add('get', '/', function () {
    header('Location: ' . BASE_URL . 'libros');
    exit;
});*/

Router::add('get',  '/', [ProductoController::class, 'create']);
//Router::add('post', 'libros',       [LibroController::class, 'store']);
//Router::add('get',  'libros',       [LibroController::class, 'index']);
//