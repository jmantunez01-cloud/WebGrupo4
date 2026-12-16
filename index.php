<?php
// Acceso: comprueba usuario y clave con la tabla Tecnicos e inicia la sesion.
require_once __DIR__ . '/includes/sesion.php';

if (sesion_iniciada()) {
    header('Location: listado_de_tickets.php');
    exit;
}

$error = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = is_string($_POST['usuario'] ?? null) ? mb_substr(trim($_POST['usuario']), 0, 50) : '';
    $contrasena = is_string($_POST['contrasena'] ?? null) ? $_POST['contrasena'] : '';

    if (!csrf_valido()) {
        $error = 'La página ha caducado. Inténtalo de nuevo.';
    } else {
        require_once __DIR__ . '/conexion.php';
        require_once __DIR__ . '/includes/intentos.php';
        $ip = $_SERVER['REMOTE_ADDR'];

        $consulta = $conexion->prepare('SELECT ID_Tecnico, Nombre, Rol, Password_Hash FROM Tecnicos WHERE Usuario = ?');
        $consulta->bind_param('s', $usuario);
        $consulta->execute();
        $tecnico = $consulta->get_result()->fetch_assoc();

        $bloqueado = acceso_bloqueado($conexion, $usuario, $ip);

        if ($bloqueado) {
            $correcto = false; // ni siquiera se comprueba la contraseña
        } elseif (isset($tecnico['Password_Hash'])) {
            $correcto = password_verify($contrasena, $tecnico['Password_Hash']);
        } else {
            // Tarda lo mismo que una comprobación real, para no revelar qué usuarios existen
            password_hash('x', PASSWORD_DEFAULT);
            $correcto = false;
        }

        if ($correcto) {
            borrar_fallos($conexion, $usuario, $ip);
            // Identificador nuevo al entrar: evita la fijación de sesión
            session_regenerate_id(true);
            $_SESSION = [
                'id_tecnico'       => $tecnico['ID_Tecnico'],
                'nombre'           => $tecnico['Nombre'],
                'rol'              => $tecnico['Rol'],
                'ultima_actividad' => time(),
            ];
            header('Location: listado_de_tickets.php');
            exit;
        }

        if ($bloqueado) {
            http_response_code(429);
            $error = 'Demasiados intentos fallidos. Espera ' . MINUTOS_BLOQUEO . ' minutos y vuelve a probar.';
        } else {
            anotar_fallo($conexion, $usuario, $ip);
            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Acceso - JKVAM</title>

    <link rel="apple-touch-icon" sizes="180x180" href="vendors/images/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="vendors/images/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="vendors/images/favicon-16x16.png" />

    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="vendors/styles/core.css" />
    <link rel="stylesheet" href="vendors/styles/icon-font.min.css" />
    <link rel="stylesheet" href="vendors/styles/style.css" />
</head>
<body class="login-page">
    <div class="login-header box-shadow">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="brand-logo">
                <a href="index.php"><img src="logojkvam.png" alt="JKVAM" /></a>
            </div>
        </div>
    </div>

    <div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-lg-7">
                    <img src="vendors/images/login-page-img.png" alt="" />
                </div>
                <div class="col-md-6 col-lg-5">
                    <div class="login-box bg-white box-shadow border-radius-10">
                        <div class="login-title">
                            <h2 class="text-center text-primary">Accede a tu cuenta</h2>
                        </div>
                        <form action="index.php" method="POST">
                            <?= campo_csrf() ?>
<?php if ($error !== ''): ?>
                            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>
                            <div class="input-group custom">
                                <input type="text" name="usuario" class="form-control form-control-lg"
                                    placeholder="Usuario" aria-label="Usuario" value="<?= e($usuario) ?>"
                                    autocomplete="username" required />
                                <div class="input-group-append custom">
                                    <span class="input-group-text"><i class="icon-copy dw dw-user1"></i></span>
                                </div>
                            </div>
                            <div class="input-group custom">
                                <input type="password" name="contrasena" class="form-control form-control-lg"
                                    placeholder="Contraseña" aria-label="Contraseña"
                                    autocomplete="current-password" required />
                                <div class="input-group-append custom">
                                    <span class="input-group-text"><i class="dw dw-padlock1"></i></span>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg btn-block">Iniciar sesión</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="vendors/scripts/core.js"></script>
    <script src="vendors/scripts/script.min.js"></script>
    <script src="vendors/scripts/process.js"></script>
    <script src="vendors/scripts/layout-settings.js"></script>
</body>
</html>
