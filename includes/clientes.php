<?php
// Datos y validación de clientes, comunes al alta y a la edición.

// Deben coincidir con el ENUM Tipo_cli de la base de datos
const CATEGORIAS_CLIENTE = ['Nuevo Cliente', 'Cliente Regular', 'Cliente VIP'];

const CLIENTE_VACIO = [
    'Nombre' => '', 'DNI' => '', 'Email' => '', 'Telefono' => '',
    'Direccion' => '', 'Tipo_cli' => 'Nuevo Cliente',
];

// Recoge los datos del formulario ya limpios
function leer_cliente(array $post): array
{
    $cliente = [];
    foreach (array_keys(CLIENTE_VACIO) as $campo) {
        $valor = $post[$campo] ?? '';
        $cliente[$campo] = is_string($valor) ? trim($valor) : '';
    }
    // 12345678-z y 12345678Z son el mismo DNI
    $cliente['DNI'] = strtoupper(str_replace([' ', '-', '.'], '', $cliente['DNI']));
    return $cliente;
}

// Devuelve los errores encontrados; vacío si todo es correcto
function validar_cliente(array $cliente): array
{
    $errores = [];
    if ($cliente['Nombre'] === '' || mb_strlen($cliente['Nombre']) > 255) {
        $errores[] = 'El nombre es obligatorio (máximo 255 caracteres).';
    }
    if (!preg_match('/^[A-Z0-9]{5,20}$/', $cliente['DNI'])) {
        $errores[] = 'El DNI / NIF / CIF es obligatorio y solo puede tener letras y números.';
    }
    if ($cliente['Email'] !== '' && (strlen($cliente['Email']) > 255 || !filter_var($cliente['Email'], FILTER_VALIDATE_EMAIL))) {
        $errores[] = 'El correo electrónico no es válido.';
    }
    if ($cliente['Telefono'] !== '' && !preg_match('/^\+?[0-9 ]{9,19}$/', $cliente['Telefono'])) {
        $errores[] = 'El teléfono no es válido.';
    }
    if (mb_strlen($cliente['Direccion']) > 255) {
        $errores[] = 'La dirección es demasiado larga (máximo 255 caracteres).';
    }
    if (!in_array($cliente['Tipo_cli'], CATEGORIAS_CLIENTE, true)) {
        $errores[] = 'La categoría no es válida.';
    }
    return $errores;
}

// Crea el cliente, o lo actualiza si se indica $id. Devuelve los errores.
function guardar_cliente(mysqli $conexion, array $cliente, ?int $id = null): array
{
    $errores = validar_cliente($cliente);
    if ($errores) {
        return $errores;
    }

    $valores = [
        $cliente['Nombre'],
        $cliente['DNI'],
        $cliente['Email'] ?: null,
        $cliente['Telefono'] ?: null,
        $cliente['Direccion'] ?: null,
        $cliente['Tipo_cli'],
    ];

    try {
        if ($id === null) {
            $consulta = $conexion->prepare(
                'INSERT INTO Cliente (Nombre, DNI, Email, Telefono, Direccion, Tipo_cli) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $consulta->bind_param('ssssss', ...$valores);
        } else {
            $consulta = $conexion->prepare(
                'UPDATE Cliente SET Nombre = ?, DNI = ?, Email = ?, Telefono = ?, Direccion = ?, Tipo_cli = ? WHERE ID_Cliente = ?'
            );
            $valores[] = $id;
            $consulta->bind_param('ssssssi', ...$valores);
        }
        $consulta->execute();
    } catch (mysqli_sql_exception $error) {
        // 1062 = valor duplicado en una clave única (el DNI)
        if ($error->getCode() === 1062) {
            return ['Ya existe un cliente con ese DNI.'];
        }
        throw $error;
    }
    return [];
}

function buscar_cliente(mysqli $conexion, int $id): ?array
{
    $consulta = $conexion->prepare('SELECT * FROM Cliente WHERE ID_Cliente = ?');
    $consulta->bind_param('i', $id);
    $consulta->execute();
    return $consulta->get_result()->fetch_assoc() ?: null;
}
