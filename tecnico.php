<?php
// Añadir un técnico (tecnico.php) o editar uno existente (tecnico.php?id=3)
require_once __DIR__ . '/includes/sesion.php';
exigir_admin();
require_once __DIR__ . '/includes/tecnicos.php';

$id = isset($_GET['id']) ? (filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0) : null;
$guardado = $id === null ? TECNICO_VACIO : buscar_tecnico($conexion, $id);
$tecnico = $guardado;
$errores = [];
// Nadie puede quitarse a sí mismo el rol ni el acceso: evita quedarse sin administradores
$es_propio = $id === $_SESSION['id_tecnico'];

if ($guardado === null) {
    http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tecnico = leer_tecnico($_POST);
    $contrasena = is_string($_POST['contrasena'] ?? null) ? $_POST['contrasena'] : '';
    $quitar = isset($_POST['quitar_acceso']);

    if ($es_propio) {
        $tecnico['Rol'] = $guardado['Rol'];
        $contrasena = ''; // la propia se cambia en mi_contrasena.php, que pide la actual
        $quitar = false;
    }

    $hash = $quitar ? null : $guardado['Password_Hash'];
    if (!csrf_valido()) {
        $errores = ['El formulario ha caducado. Vuelve a enviarlo.'];
    } elseif ($quitar && $contrasena !== '') {
        $errores = ['Elige entre quitar el acceso o poner una contraseña nueva.'];
    } else {
        $errores = validar_tecnico($tecnico, $hash !== null || $contrasena !== '', $contrasena);
    }

    if (!$errores) {
        if ($contrasena !== '') {
            $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        }
        $errores = guardar_tecnico($conexion, $tecnico, $hash, $id);
    }
    if (!$errores) {
        guardar_aviso($id === null ? 'Técnico añadido.' : 'Cambios guardados.');
        header('Location: listado_tecnicos.php');
        exit;
    }
}

$titulo = $id === null ? 'Añadir técnico' : 'Editar técnico';
$css = 'cliente.css';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
<?php if ($guardado === null): ?>
                    <p class="mb-0">Ese técnico no existe. <a href="listado_tecnicos.php">Volver al listado</a></p>
<?php else: ?>
                    <form method="POST" autocomplete="off">
                        <?= campo_csrf() ?>
                        <h3 class="form-section-title mb-20"><?= e($titulo) ?></h3>
                        <?= mostrar_errores($errores) ?>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="Nombre">Nombre completo</label>
                                <input type="text" id="Nombre" name="Nombre" maxlength="255" value="<?= e($tecnico['Nombre']) ?>" class="form-control form-control-custom" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="Especializacion">Especialidad</label>
                                <input type="text" id="Especializacion" name="Especializacion" maxlength="100" value="<?= e($tecnico['Especializacion']) ?>" class="form-control form-control-custom" placeholder="Hardware, Software, Redes..." required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="Disponibilidad">Disponibilidad</label>
                                <select id="Disponibilidad" name="Disponibilidad" class="form-control form-control-custom select-custom">
<?php foreach (DISPONIBILIDADES as $opcion): ?>
                                    <option<?= $opcion === $tecnico['Disponibilidad'] ? ' selected' : '' ?>><?= e($opcion) ?></option>
<?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <h3 class="form-section-title">Acceso a la aplicación</h3>
                        <p class="form-description">
                            <?= $guardado['Password_Hash'] === null
                                ? 'Ahora no puede entrar. Para darle acceso, ponle usuario y contraseña.'
                                : 'Puede entrar con su usuario y contraseña.' ?>
                        </p>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="Usuario">Usuario</label>
                                <input type="text" id="Usuario" name="Usuario" maxlength="50" value="<?= e($tecnico['Usuario']) ?>" class="form-control form-control-custom" autocomplete="off">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="Rol">Rol</label>
                                <select id="Rol" name="Rol" class="form-control form-control-custom select-custom"<?= $es_propio ? ' disabled' : '' ?>>
<?php foreach (ROLES as $valor => $nombre): ?>
                                    <option value="<?= e($valor) ?>"<?= $valor === $tecnico['Rol'] ? ' selected' : '' ?>><?= e($nombre) ?></option>
<?php endforeach; ?>
                                </select>
                            </div>
<?php if ($es_propio): ?>
                            <div class="col-12">
                                <p>No puedes cambiar tu propio rol ni quitarte el acceso. Tu contraseña se cambia en <a href="mi_contrasena.php"><u>Cambiar contraseña</u></a>.</p>
                            </div>
<?php else: ?>
                            <div class="col-md-6 form-group">
                                <label for="contrasena"><?= $guardado['Password_Hash'] === null ? 'Contraseña' : 'Contraseña nueva (vacío = no cambiarla)' ?></label>
                                <input type="password" id="contrasena" name="contrasena" minlength="10" maxlength="72" class="form-control form-control-custom" autocomplete="new-password">
                                <small class="text-muted">Mínimo 10 caracteres. Pídele que la cambie después de entrar.</small>
                            </div>
<?php if ($guardado['Password_Hash'] !== null): ?>
                            <div class="col-12 form-group">
                                <label><input type="checkbox" name="quitar_acceso" value="1"> Quitar el acceso (se conservan sus tickets y notas)</label>
                            </div>
<?php endif; ?>
<?php endif; ?>
                        </div>
                        <div class="clearfix">
                            <a href="listado_tecnicos.php" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-register">Guardar</button>
                        </div>
                    </form>
<?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
