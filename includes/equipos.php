<?php
// Datos, validación y guardado de los equipos de los clientes.

// Opciones del desplegable de tipo
const TIPOS_EQUIPO = ['Sobremesa', 'Portátil', 'Servidor', 'Impresora', 'Dispositivo de red', 'Móvil o tableta', 'Otro'];

const EQUIPO_VACIO = ['Tipo_Equipo' => 'Sobremesa', 'Marca' => '', 'Modelo' => '', 'Num_Serie' => ''];

function leer_equipo(array $post): array
{
    $equipo = [];
    foreach (array_keys(EQUIPO_VACIO) as $campo) {
        $equipo[$campo] = is_string($post[$campo] ?? null) ? trim($post[$campo]) : '';
    }
    return $equipo;
}

function validar_equipo(array $equipo): array
{
    $errores = [];
    if (!in_array($equipo['Tipo_Equipo'], TIPOS_EQUIPO, true)) {
        $errores[] = 'El tipo de equipo no es válido.';
    }
    if ($equipo['Marca'] === '' || mb_strlen($equipo['Marca']) > 100) {
        $errores[] = 'La marca es obligatoria (máximo 100 caracteres).';
    }
    if (mb_strlen($equipo['Modelo']) > 100) {
        $errores[] = 'El modelo es demasiado largo (máximo 100 caracteres).';
    }
    if (mb_strlen($equipo['Num_Serie']) > 100) {
        $errores[] = 'El número de serie es demasiado largo (máximo 100 caracteres).';
    }
    return $errores;
}

// Crea el equipo para ese cliente, o actualiza el equipo $id si se indica
function guardar_equipo(mysqli $conexion, array $equipo, int $id_cliente, ?int $id): void
{
    $modelo = $equipo['Modelo'] ?: null;
    $serie = $equipo['Num_Serie'] ?: null;

    if ($id === null) {
        $consulta = $conexion->prepare('INSERT INTO Equipo (Tipo_Equipo, Marca, Modelo, Num_Serie, ID_Cliente) VALUES (?, ?, ?, ?, ?)');
        $consulta->bind_param('ssssi', $equipo['Tipo_Equipo'], $equipo['Marca'], $modelo, $serie, $id_cliente);
    } else {
        $consulta = $conexion->prepare('UPDATE Equipo SET Tipo_Equipo = ?, Marca = ?, Modelo = ?, Num_Serie = ? WHERE ID_Equipo = ?');
        $consulta->bind_param('ssssi', $equipo['Tipo_Equipo'], $equipo['Marca'], $modelo, $serie, $id);
    }
    $consulta->execute();
}

function buscar_equipo(mysqli $conexion, int $id): ?array
{
    $consulta = $conexion->prepare('SELECT * FROM Equipo WHERE ID_Equipo = ?');
    $consulta->bind_param('i', $id);
    $consulta->execute();
    return $consulta->get_result()->fetch_assoc() ?: null;
}

function equipos_cliente(mysqli $conexion, int $id_cliente): array
{
    $consulta = $conexion->prepare('SELECT * FROM Equipo WHERE ID_Cliente = ? ORDER BY Marca, Modelo');
    $consulta->bind_param('i', $id_cliente);
    $consulta->execute();
    return $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
}
