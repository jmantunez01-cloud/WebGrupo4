<?php
// Da usuario, contraseña y rol a un técnico. Solo funciona desde la terminal:
//   C:\xampp\php\php.exe herramientas\poner_contrasena.php
// Guarda los datos en la base de datos de config.php y muestra el SQL
// equivalente, para poder ejecutarlo en el phpMyAdmin de otro servidor.

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../conexion.php';

function preguntar(string $texto): string
{
    echo $texto;
    return trim((string) fgets(STDIN));
}

echo "Técnicos:\n";
foreach ($conexion->query('SELECT ID_Tecnico, Nombre, Usuario, Rol FROM Tecnicos ORDER BY ID_Tecnico') as $t) {
    echo "  {$t['ID_Tecnico']}. {$t['Nombre']} (usuario: " . ($t['Usuario'] ?? 'sin usuario') . ", rol: {$t['Rol']})\n";
}

$id = (int) preguntar("\nNúmero del técnico: ");
$consulta = $conexion->prepare('SELECT COUNT(*) FROM Tecnicos WHERE ID_Tecnico = ?');
$consulta->bind_param('i', $id);
$consulta->execute();
if ($consulta->get_result()->fetch_row()[0] === 0) {
    exit("No existe ese técnico.\n");
}

$usuario = preguntar('Usuario para entrar (letras, números, punto, guion): ');
if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $usuario)) {
    exit("Usuario no válido: de 3 a 50 caracteres, sin espacios ni tildes.\n");
}

$rol = preguntar('Rol (admin o empleado): ');
if (!in_array($rol, ['admin', 'empleado'], true)) {
    exit("Rol no válido.\n");
}

echo "Aviso: la contraseña se verá mientras la escribes.\n";
$contrasena = preguntar('Contraseña (de 10 a 72 caracteres): ');
// bcrypt ignora todo lo que pase de 72 bytes
if (strlen($contrasena) < 10 || strlen($contrasena) > 72) {
    exit("La contraseña debe tener entre 10 y 72 caracteres.\n");
}

$hash = password_hash($contrasena, PASSWORD_DEFAULT);

try {
    $consulta = $conexion->prepare('UPDATE Tecnicos SET Usuario = ?, Password_Hash = ?, Rol = ? WHERE ID_Tecnico = ?');
    $consulta->bind_param('sssi', $usuario, $hash, $rol, $id);
    $consulta->execute();
} catch (mysqli_sql_exception $e) {
    exit($e->getCode() === 1062 ? "Ese usuario ya lo tiene otro técnico.\n" : 'Error: ' . $e->getMessage() . "\n");
}

echo "\nGuardado. SQL equivalente para otro servidor:\n\n";
echo "UPDATE Tecnicos SET Usuario = '$usuario', Password_Hash = '$hash', Rol = '$rol' WHERE ID_Tecnico = $id;\n";
