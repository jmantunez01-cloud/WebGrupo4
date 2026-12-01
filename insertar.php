<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_once "conexion.php";

    $nombre = $_POST['nombre'] ?? '';
    $dni = $_POST['dni'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $tipo_cli = $_POST['tipo_cli'] ?? '';

    $sql = "INSERT INTO Cliente (Nombre, DNI, Email, Telefono, Direccion, Tipo_cli)
            VALUES (?, ?, ?, ?, ?, ?)";

    $consulta = $conexion->prepare($sql);

    if (!$consulta) {
        die("Error al preparar la consulta: " . $conexion->error);
    }

    $consulta->bind_param("ssssss", $nombre, $dni, $email, $telefono, $direccion, $tipo_cli);

    if ($consulta->execute()) {
        echo "Cliente registrado correctamente.";
    } else {
        echo "Error al insertar los datos: " . $consulta->error;
    }

    $consulta->close();
    $conexion->close();

} else {
    echo "No se ha enviado ningún formulario.";
}

?>

<br><br>
<a href="crear_cliente.html">Volver al formulario</a>
<br>
<a href="listado_clientes.html">Ver clientes</a>