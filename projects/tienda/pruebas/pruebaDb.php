<?php
namespace pruebas;

require_once __DIR__ . '/../vendor/autoload.php';        
require_once __DIR__ . '/../config/database.php';   

use RuntimeException;

use App\Core\DataBase;

$a = DataBase::getInstancia();
$b = DataBase::getInstancia();
echo ($a === $b ? 'OK: misma instancia' : 'FALLO: son distintas');

