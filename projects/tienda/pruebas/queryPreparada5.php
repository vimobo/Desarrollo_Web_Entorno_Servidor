<?php

require_once __DIR__ . '/../config/database.php';

  $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_DATABASE . ';charset=' . DB_CHARSET;
  
  $opciones = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
  ];

  try {
      $conexion = new PDO($dsn, DB_USER, DB_PASSWORD, $opciones);
      echo "conexion exitosa" . PHP_EOL;
  } catch (PDOException $e) {
      error_log('Error de conexión: ' . $e->getMessage());
      http_response_code(500);
      exit('Error crítico de conexión.');
  }


$precio = 100;
// EJEMPLO 1: bindValue()
$stmt1 = $conexion->prepare(
'SELECT id, nombre, precio
FROM productos
WHERE precio < :precio'
);
$stmt1->bindValue(':precio', $precio, PDO::PARAM_INT);
// Modificamos la variable.
$precio = 50;
$stmt1->execute();
$resultado1 = $stmt1->fetchAll(PDO::FETCH_ASSOC);
// Utiliza el valor 100.
// EJEMPLO 2: bindParam()
$stmt2 = $conexion->prepare(
'SELECT id, nombre, precio
FROM productos
WHERE precio < :precio'
);
$stmt2->bindParam(':precio', $precio, PDO::PARAM_INT);
// Modificamos nuevamente la variable.
$precio = 30;
$stmt2->execute();
$resultado2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
// Utiliza el valor 30


print_r($resultado1);
print_r($resultado2);

$conexion = null;