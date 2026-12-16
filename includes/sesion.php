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

function exigir_login(): void
{
    if (!sesion_iniciada()) {
        header('Location: index.php');
        exit;
    }
}

// Escapa un texto para mostrarlo en HTML (evita XSS)
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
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
