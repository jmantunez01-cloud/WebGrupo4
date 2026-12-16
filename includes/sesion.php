<?php
// Sesión, control de acceso y utilidades comunes.
// Toda página privada debe empezar con este archivo y llamar a exigir_login().

const MINUTOS_INACTIVIDAD = 30;

// Detrás de un proxy o balanceador, el HTTPS original llega en X-Forwarded-Proto
$es_https = ($_SERVER['HTTPS'] ?? 'off') === 'on'
    || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,          // se borra al cerrar el navegador
    'path'     => '/',
    'secure'   => $es_https,  // en local se trabaja sin HTTPS
    'httponly' => true,       // JavaScript no puede leer la cookie
    'samesite' => 'Lax',
]);
session_name('JKVAM');
session_start();
unset($es_https);

// Cerrar la sesión si lleva demasiado tiempo sin usarse
if (isset($_SESSION['id_tecnico'])) {
    if (time() - ($_SESSION['ultima_actividad'] ?? 0) > MINUTOS_INACTIVIDAD * 60) {
        $_SESSION = [];
        session_regenerate_id(true);
    } else {
        $_SESSION['ultima_actividad'] = time();
    }
}

function sesion_iniciada(): bool
{
    return isset($_SESSION['id_tecnico']);
}

// Resumen del hash de la contraseña. Se guarda en la sesión para detectar si ha
// cambiado, sin copiar ahí el hash real.
function huella_contrasena(string $hash): string
{
    return hash('sha256', $hash);
}

function iniciar_sesion(array $tecnico): void
{
    // Identificador nuevo al entrar: evita la fijación de sesión
    session_regenerate_id(true);
    $_SESSION = [
        'id_tecnico'       => $tecnico['ID_Tecnico'],
        'nombre'           => $tecnico['Nombre'],
        'rol'              => $tecnico['Rol'],
        'huella'           => huella_contrasena($tecnico['Password_Hash']),
        'ultima_actividad' => time(),
    ];
}

// Comprueba la cuenta en cada página: si un administrador quita el acceso, cambia
// el rol o la contraseña, se aplica al momento y no cuando caduque la sesión.
function exigir_login(): void
{
    global $conexion;

    if (sesion_iniciada()) {
        require_once __DIR__ . '/../conexion.php';
        $consulta = $conexion->prepare('SELECT Nombre, Rol, Password_Hash FROM Tecnicos WHERE ID_Tecnico = ?');
        $consulta->bind_param('i', $_SESSION['id_tecnico']);
        $consulta->execute();
        $tecnico = $consulta->get_result()->fetch_assoc();

        if (isset($tecnico['Password_Hash'])
            && hash_equals(huella_contrasena($tecnico['Password_Hash']), $_SESSION['huella'] ?? '')) {
            $_SESSION['nombre'] = $tecnico['Nombre'];
            $_SESSION['rol'] = $tecnico['Rol'];
            return;
        }
        $_SESSION = [];
        session_regenerate_id(true);
    }

    header('Location: index.php');
    exit;
}

function es_admin(): bool
{
    return ($_SESSION['rol'] ?? '') === 'admin';
}

function exigir_admin(): void
{
    exigir_login();
    if (!es_admin()) {
        http_response_code(403);
        exit('Esta página es solo para administradores. <a href="listado_de_tickets.php">Volver</a>');
    }
}

// Cualquier error no controlado va al registro del servidor, no al visitante
set_exception_handler(function (Throwable $error): void {
    error_log('JKVAM: ' . $error);
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo 'Ha ocurrido un error. Inténtalo de nuevo más tarde.';
});

// Mensaje que se muestra una sola vez, en la siguiente página que se abra
function guardar_aviso(string $texto): void
{
    $_SESSION['aviso'] = $texto;
}

function mostrar_aviso(): string
{
    $texto = $_SESSION['aviso'] ?? '';
    unset($_SESSION['aviso']);
    return $texto === '' ? '' : '<div class="alert alert-success" role="alert">' . e($texto) . '</div>';
}

// Lista de errores de un formulario; vacío si no hay ninguno
function mostrar_errores(array $errores): string
{
    if (!$errores) {
        return '';
    }
    return '<div class="alert alert-danger" role="alert"><ul class="mb-0"><li>'
        . implode('</li><li>', array_map('e', $errores))
        . '</li></ul></div>';
}

// Escapa un texto para mostrarlo en HTML (evita XSS)
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

// Añade la fecha del archivo a su dirección (css/comun.css?v=...): el hosting
// los deja 30 días en caché y, sin esto, los cambios no llegarían al navegador.
function recurso(string $ruta): string
{
    return e($ruta . '?v=' . filemtime(__DIR__ . '/../' . $ruta));
}

// Token CSRF: demuestra que el formulario se ha enviado desde nuestra web
function campo_csrf(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrf_valido(): bool
{
    $token = $_POST['csrf'] ?? '';
    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}
