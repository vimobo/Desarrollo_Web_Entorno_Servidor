<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/vendor/autoload.php';
require BASE_PATH . '/config/database.php';

use App\Core\DataBase;
use App\Models\Producto;
use App\Repositories\ProductoRepository;

// ---------------- Paso 1: el modelo Producto ----------------
$p = new Producto(null, 1, 'Prueba', null, '10.00', '8.50', 3);
echo ($p->precioFinal() === '8.50' && $p->enOferta() ? 'OK' : 'FALLO') . ': con oferta' . PHP_EOL;

$q = new Producto(null, 1, 'Prueba', null, '10.00', null, 3);
echo ($q->precioFinal() === '10.00' && !$q->enOferta() ? 'OK' : 'FALLO') . ': sin oferta' . PHP_EOL;

// ---------------- Paso 2: leer (Read) ----------------
$repo = new ProductoRepository();

$productos = $repo->findAllActivos();
echo (count($productos) >= 6 ? 'OK' : 'FALLO') . ': hay al menos 6 productos activos' . PHP_EOL;
echo ($productos[0] instanceof Producto ? 'OK' : 'FALLO') . ': devuelve objetos Producto' . PHP_EOL;
echo (is_string($productos[0]->precio) ? 'OK' : 'FALLO') . ': el DECIMAL llega como string' . PHP_EOL;

$uno = $repo->findById($productos[0]->id);
echo ($uno !== null && $uno->nombre === $productos[0]->nombre ? 'OK' : 'FALLO') . ': findById encuentra el producto' . PHP_EOL;
echo ($repo->findById(999999) === null ? 'OK' : 'FALLO') . ': un id inexistente devuelve null' . PHP_EOL;

// ---------------- Paso 3: crear (Create) ----------------
$nuevo = new Producto(null, 1, 'Producto de prueba', null, '12.50', null, 7);
$idPrueba = $repo->create($nuevo);
echo ($idPrueba > 0 ? 'OK' : 'FALLO') . ': create devuelve el id (' . $idPrueba . ')' . PHP_EOL;

$leido = $repo->findById($idPrueba);
echo ($leido !== null && $leido->nombre === 'Producto de prueba' ? 'OK' : 'FALLO') . ': se guardó el nombre' . PHP_EOL;
echo ($leido !== null && $leido->precioOferta === null && $leido->descripcion === null ? 'OK' : 'FALLO') . ': los NULL se conservan' . PHP_EOL;
echo ($leido !== null && $leido->activo === true ? 'OK' : 'FALLO') . ': activo es true' . PHP_EOL;

// Limpieza (hasta que exista delete() en el repositorio)
DataBase::getInstancia()->execute('DELETE FROM productos WHERE id = :id', [':id' => ['value' => $idPrueba]]);
