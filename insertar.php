<?php

require_once __DIR__ . '/includes/sesion.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_valido()) {
        http_response_code(403);
        exit('El formulario ha caducado. Vuelve atrás, recarga la página e inténtalo de nuevo.');
    }

    require_once __DIR__ . '/conexion.php';

    $nombre = $_POST['nombre'] ?? '';
    $dni = $_POST['dni'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $tipo_cli = $_POST['tipo_cli'] ?? '';

    $sql = "INSERT INTO Cliente (Nombre, DNI, Email, Telefono, Direccion, Tipo_cli)
            VALUES (?, ?, ?, ?, ?, ?)";

    try {
        $consulta = $conexion->prepare($sql);
        $consulta->bind_param("ssssss", $nombre, $dni, $email, $telefono, $direccion, $tipo_cli);
        $consulta->execute();
        $consulta->close();

        echo "Cliente registrado correctamente.";
    } catch (mysqli_sql_exception $e) {
        // 1062 = valor duplicado en una clave única (el DNI)
        if ($e->getCode() === 1062) {
            http_response_code(409);
            echo "Ya existe un cliente con ese DNI.";
        } else {
            // El detalle va al registro del servidor, no al visitante
            error_log('JKVAM: error al insertar cliente: ' . $e->getMessage());
            http_response_code(500);
            echo "No se ha podido registrar el cliente.";
        }
    }

    $conexion->close();

} else {
    echo "No se ha enviado ningún formulario.";
}

?>

<br><br>
<a href="crear_cliente.php">Volver al formulario</a>
<br>
<a href="listado_clientes.php">Ver clientes</a>