<?php
// Abre la conexión con la base de datos y la deja en $conexion.
// Las credenciales están en config.php, que no se sube a GitHub.

$archivo_config = __DIR__ . '/config.php';

if (!is_file($archivo_config)) {
    error_log('JKVAM: falta config.php (copia config.example.php y rellénalo).');
    http_response_code(500);
    exit('El servicio no está disponible en este momento.');
}

$config = require $archivo_config;

// Hace que mysqli lance excepciones en cualquier versión de PHP
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexion = new mysqli(
        $config['servidor'],
        $config['usuario'],
        $config['password'],
        $config['basedatos'],
        $config['puerto']
    );
    $conexion->set_charset('utf8mb4');

    // El hosting puede estar en otra zona horaria: PHP y MySQL usan la hora de España
    date_default_timezone_set('Europe/Madrid');
    $conexion->query("SET time_zone = '" . date('P') . "'");
} catch (mysqli_sql_exception $e) {
    // El detalle va al registro del servidor, no al visitante
    error_log('JKVAM: error de conexión: ' . $e->getMessage());
    http_response_code(500);
    exit('El servicio no está disponible en este momento.');
}

// No dejar las credenciales en memoria para el resto de la página
unset($config, $archivo_config);
