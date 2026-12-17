<?php

namespace pruebas;

use App\Core\DataBase;
use InvalidArgumentException;
use PDOException;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use RuntimeException;

$db = DataBase::getInstancia();
$db->execute('SELECT id, nombre FROM categorias WHERE id = :id', [':id' => ['value' => 1]]);
echo 'OK: execute() con parámetros no lanzó excepción' . PHP_EOL;
try {
    $db->execute('SELECT * FROM tabla_que_no_existe');
    echo 'FALLO: debería lanzar PDOException' . PHP_EOL;
} catch (PDOException $e) {
    echo 'OK: PDOException capturada (la clase no la oculta)' . PHP_EOL;
}
try {
    $db->execute('SELECT id FROM categorias WHERE id = :x', [':x' => 5]); // formato incorrecto
    echo 'FALLO: debería lanzar InvalidArgumentException' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'OK: formato de parámetros validado' . PHP_EOL;
}