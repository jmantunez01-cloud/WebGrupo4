<?php

$servidor = "sql109.infinityfree.com";
$usuario = "if0_43223292";
$password = "uY4lTxBtABDVYR";
$basedatos = "if0_43223292_JKVAM";
$puerto = 3306;

// Crear conexión
$conexion = new mysqli(
    $servidor,
    $usuario,
    $password,
    $basedatos,
    $puerto
);

// Comprobar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Establecer codificación
$conexion->set_charset("utf8mb4");

?>
