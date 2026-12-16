<?php
// Técnicos: son también los usuarios que inician sesión.
// Sin contraseña (Password_Hash NULL) un técnico existe, pero no puede entrar.

const ROLES = ['empleado' => 'Empleado', 'admin' => 'Administrador'];
const DISPONIBILIDADES = ['Disponible', 'Ocupado'];
const TECNICO_VACIO = [
    'Nombre' => '', 'Especializacion' => '', 'Disponibilidad' => 'Disponible',
    'Usuario' => '', 'Rol' => 'empleado', 'Password_Hash' => null,
];

// Devuelve el error de la contraseña, o null si es válida
function error_contrasena(string $contrasena): ?string
{
    // bcrypt ignora todo lo que pase de 72 bytes
    if (mb_strlen($contrasena) < 10 || strlen($contrasena) > 72) {
        return 'La contraseña debe tener entre 10 y 72 caracteres.';
    }
    return null;
}

function leer_tecnico(array $post): array
{
    $tecnico = [];
    foreach (['Nombre', 'Especializacion', 'Disponibilidad', 'Usuario', 'Rol'] as $campo) {
        $tecnico[$campo] = is_string($post[$campo] ?? null) ? trim($post[$campo]) : '';
    }
    return $tecnico;
}

// $con_acceso indica si, después de guardar, el técnico podrá entrar
function validar_tecnico(array $tecnico, bool $con_acceso, string $contrasena): array
{
    $errores = [];
    if ($tecnico['Nombre'] === '' || mb_strlen($tecnico['Nombre']) > 255) {
        $errores[] = 'El nombre es obligatorio (máximo 255 caracteres).';
    }
    if ($tecnico['Especializacion'] === '' || mb_strlen($tecnico['Especializacion']) > 100) {
        $errores[] = 'La especialidad es obligatoria (máximo 100 caracteres).';
    }
    if (!in_array($tecnico['Disponibilidad'], DISPONIBILIDADES, true)) {
        $errores[] = 'La disponibilidad no es válida.';
    }
    if (!isset(ROLES[$tecnico['Rol']])) {
        $errores[] = 'El rol no es válido.';
    }
    if ($tecnico['Usuario'] === '') {
        if ($con_acceso) {
            $errores[] = 'Para poder entrar necesita un usuario.';
        }
    } elseif (!preg_match('/^[A-Za-z0-9._-]{3,50}$/D', $tecnico['Usuario'])) {
        $errores[] = 'El usuario debe tener de 3 a 50 letras, números, puntos o guiones, sin tildes.';
    }
    if ($contrasena !== '' && ($error = error_contrasena($contrasena)) !== null) {
        $errores[] = $error;
    }
    return $errores;
}

// Crea el técnico, o actualiza el $id indicado. Devuelve los errores.
function guardar_tecnico(mysqli $conexion, array $tecnico, ?string $hash, ?int $id): array
{
    $usuario = $tecnico['Usuario'] ?: null;
    $valores = [$tecnico['Nombre'], $tecnico['Especializacion'], $tecnico['Disponibilidad'], $usuario, $tecnico['Rol'], $hash];

    try {
        if ($id === null) {
            $consulta = $conexion->prepare(
                'INSERT INTO Tecnicos (Nombre, Especializacion, Disponibilidad, Usuario, Rol, Password_Hash) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $consulta->bind_param('ssssss', ...$valores);
        } else {
            $consulta = $conexion->prepare(
                'UPDATE Tecnicos SET Nombre = ?, Especializacion = ?, Disponibilidad = ?, Usuario = ?, Rol = ?, Password_Hash = ? WHERE ID_Tecnico = ?'
            );
            $valores[] = $id;
            $consulta->bind_param('ssssssi', ...$valores);
        }
        $consulta->execute();
    } catch (mysqli_sql_exception $error) {
        // 1062 = valor duplicado en una clave única (el usuario)
        if ($error->getCode() === 1062) {
            return ['Ese usuario ya lo tiene otro técnico.'];
        }
        throw $error;
    }
    return [];
}

function buscar_tecnico(mysqli $conexion, int $id): ?array
{
    $consulta = $conexion->prepare('SELECT * FROM Tecnicos WHERE ID_Tecnico = ?');
    $consulta->bind_param('i', $id);
    $consulta->execute();
    return $consulta->get_result()->fetch_assoc() ?: null;
}
