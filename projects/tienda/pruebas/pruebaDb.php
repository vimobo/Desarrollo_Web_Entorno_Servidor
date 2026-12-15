<?php
namespace pruebas;

require_once __DIR__ . '/../autoloader.php';        
require_once __DIR__ . '/../config/database.php';   

use RuntimeException;

use Core\DataBase;

$a = DataBase::getInstancia();
$b = DataBase::getInstancia();
echo ($a === $b ? 'OK: misma instancia' : 'FALLO: son distintas');

