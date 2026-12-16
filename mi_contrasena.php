<?php
// Cada usuario cambia aquí su propia contraseña
require_once __DIR__ . '/includes/sesion.php';
exigir_login();
require_once __DIR__ . '/includes/tecnicos.php';
require_once __DIR__ . '/includes/intentos.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = fn(string $campo): string => is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';
    $nueva = $texto('nueva');
    $tecnico = buscar_tecnico($conexion, $_SESSION['id_tecnico']);
    $ip = $_SERVER['REMOTE_ADDR'];

    if (!csrf_valido()) {
        $errores[] = 'El formulario ha caducado. Vuelve a enviarlo.';
    } elseif (acceso_bloqueado($conexion, $tecnico['Usuario'], $ip)) {
        $errores[] = 'Demasiados intentos fallidos. Espera ' . MINUTOS_BLOQUEO . ' minutos y vuelve a probar.';
    } elseif (!password_verify($texto('actual'), $tecnico['Password_Hash'])) {
        anotar_fallo($conexion, $tecnico['Usuario'], $ip);
        $errores[] = 'La contraseña actual no es correcta.';
    } elseif (($error = error_contrasena($nueva)) !== null) {
        $errores[] = $error;
    } elseif ($nueva !== $texto('repetida')) {
        $errores[] = 'Las dos contraseñas nuevas no coinciden.';
    } else {
        $tecnico['Password_Hash'] = password_hash($nueva, PASSWORD_DEFAULT);
        $errores = guardar_tecnico($conexion, $tecnico, $tecnico['Password_Hash'], $tecnico['ID_Tecnico']);
        if (!$errores) {
            borrar_fallos($conexion, $tecnico['Usuario'], $ip);
            // Esta sesión sigue abierta; las de otros dispositivos se cierran solas
            iniciar_sesion($tecnico);
            guardar_aviso('Contraseña cambiada.');
            header('Location: mi_contrasena.php');
            exit;
        }
    }
}

$campos = [
    'actual'   => ['Contraseña actual', 'current-password'],
    'nueva'    => ['Contraseña nueva (mínimo 10 caracteres)', 'new-password'],
    'repetida' => ['Repite la contraseña nueva', 'new-password'],
];

$titulo = 'Cambiar contraseña';
$css = 'cliente.css';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <?= mostrar_aviso() ?>
                <div class="pd-20 card-box mb-30">
                    <h3 class="form-section-title mb-20">Cambiar contraseña</h3>
                    <form method="POST">
                        <?= campo_csrf() ?>
                        <?= mostrar_errores($errores) ?>
<?php foreach ($campos as $campo => [$etiqueta, $autocompletar]): ?>
                        <div class="form-group">
                            <label for="<?= $campo ?>"><?= e($etiqueta) ?></label>
                            <input type="password" id="<?= $campo ?>" name="<?= $campo ?>" maxlength="72" autocomplete="<?= $autocompletar ?>" class="form-control form-control-custom" required>
                        </div>
<?php endforeach; ?>
                        <div class="clearfix">
                            <button type="submit" class="btn btn-register">Cambiar contraseña</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
