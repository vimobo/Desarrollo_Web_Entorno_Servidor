<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/vendor/autoload.php';
require BASE_PATH . '/config/database.php';

use App\Core\DataBase;

$db = DataBase::getInstancia();

// ---------------- Paso 1: Singleton ----------------
echo (DataBase::getInstancia() === $db ? 'OK' : 'FALLO') . ': getInstancia devuelve siempre la misma instancia' . PHP_EOL;

// ---------------- Paso 2: execute() ----------------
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

// ---------------- Paso 3: fetchAll() y fetchRow() ----------------
$db->execute('SELECT id, nombre FROM categorias ORDER BY id');
$categorias = $db->fetchAll();
echo (count($categorias) >= 3 ? 'OK' : 'FALLO') . ': fetchAll devuelve las categorías' . PHP_EOL;
echo (isset($categorias[0]['nombre']) ? 'OK' : 'FALLO') . ': las filas son arrays asociativos' . PHP_EOL;
echo ($db->fetchAll() === [] ? 'OK' : 'FALLO') . ': sin consulta activa devuelve []' . PHP_EOL;

$db->execute('SELECT id FROM categorias ORDER BY id');
$n = 0;
while ($db->fetchRow() !== null) {
    $n++;
}
echo ($n === count($categorias) ? 'OK' : 'FALLO') . ': fetchRow recorre todas las filas' . PHP_EOL;

// ---------------- Paso 4: lastInsertId() y affectedRows() ----------------
$db->execute(
    'INSERT INTO categorias (nombre, descripcion) VALUES (:n, :d)',
    [':n' => ['value' => 'Prueba DataBase'], ':d' => ['value' => null]]
);

$id = $db->lastInsertId();
echo ($id > 0 ? 'OK' : 'FALLO') . ': lastInsertId = ' . $id . PHP_EOL;

$db->execute(
    'UPDATE categorias SET descripcion = :d WHERE id = :id',
    [':d' => ['value' => 'cambiada'], ':id' => ['value' => $id]]
);
echo ($db->affectedRows() === 1 ? 'OK' : 'FALLO') . ': UPDATE afectó 1 fila' . PHP_EOL;

$db->execute(
    'UPDATE categorias SET descripcion = :d WHERE id = :id',
    [':d' => ['value' => 'cambiada'], ':id' => ['value' => $id]]
);
echo ($db->affectedRows() === 0 ? 'OK' : 'FALLO') . ': mismos valores = 0 filas' . PHP_EOL;

$db->execute('DELETE FROM categorias WHERE id = :id', [':id' => ['value' => $id]]);
echo ($db->affectedRows() === 1 ? 'OK' : 'FALLO') . ': DELETE afectó 1 fila' . PHP_EOL;

// ---------------- Paso 5: transacciones ----------------
$db->beginTransaction();
echo ($db->inTransaction() ? 'OK' : 'FALLO') . ': hay transacción activa' . PHP_EOL;
$db->execute('INSERT INTO categorias (nombre) VALUES (:n)', [':n' => ['value' => 'Temporal']]);
$db->rollBack();

$db->execute('SELECT id FROM categorias WHERE nombre = :n', [':n' => ['value' => 'Temporal']]);
echo ($db->fetchAll() === [] ? 'OK' : 'FALLO') . ': rollBack deshizo el INSERT' . PHP_EOL;

$db->beginTransaction();
$db->execute('INSERT INTO categorias (nombre) VALUES (:n)', [':n' => ['value' => 'Confirmada']]);
$db->commit();
$db->execute('SELECT id FROM categorias WHERE nombre = :n', [':n' => ['value' => 'Confirmada']]);
echo (count($db->fetchAll()) === 1 ? 'OK' : 'FALLO') . ': commit conservó el INSERT' . PHP_EOL;

$db->execute('DELETE FROM categorias WHERE nombre = :n', [':n' => ['value' => 'Confirmada']]); // limpieza

// ---------------- Paso 6: close() ----------------
$db->close();
$nueva = DataBase::getInstancia();
echo ($nueva !== $db ? 'OK' : 'FALLO') . ': tras close() se crea una instancia nueva' . PHP_EOL;

try {
    $db->execute('SELECT 1');
    echo 'FALLO: la instancia cerrada debería lanzar excepción' . PHP_EOL;
} catch (RuntimeException $e) {
    echo 'OK: ' . $e->getMessage() . PHP_EOL;
}
