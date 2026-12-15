<?php
namespace pruebas;

require_once __DIR__ . '/../autoloader.php';        
require_once __DIR__ . '/../config/database.php';   

use RuntimeException;

use Core\DataBase;


try {
    DataBase::getInstancia();
    echo 'FALLO: debería haber lanzado una excepción' . PHP_EOL;
} catch (RuntimeException $e) {
    echo 'OK: ' . $e->getMessage() . ' (causa: ' . get_class($e->getPrevious()) . ')' . PHP_EOL;
}