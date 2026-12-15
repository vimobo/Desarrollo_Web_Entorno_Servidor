<?php


// URL base calculada a partir de la ubicación de public/index.php.
// Funciona con php -S, con Apache en una subcarpeta y con un host virtual.
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'], 2)), '/') . '/');


