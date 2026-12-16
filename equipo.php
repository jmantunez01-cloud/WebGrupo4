<?php
// Pantalla para añadir un equipo (equipo.php?cliente=2) o editar uno existente (equipo.php?id=5)
require_once __DIR__ . '/includes/sesion.php';
exigir_login();
require_once __DIR__ . '/includes/clientes.php';
require_once __DIR__ . '/includes/equipos.php';
require_once __DIR__ . '/conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$equipo = $id === null ? EQUIPO_VACIO : buscar_equipo($conexion, $id);
// Al editar, el cliente es siempre el dueño del equipo, no lo que diga la dirección
$id_cliente = $id === null
    ? (filter_input(INPUT_GET, 'cliente', FILTER_VALIDATE_INT) ?: 0)
    : ($equipo['ID_Cliente'] ?? 0);
$cliente = buscar_cliente($conexion, $id_cliente);
$errores = [];

if ($cliente === null) {
    http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $equipo = leer_equipo($_POST);
    $errores = csrf_valido() ? validar_equipo($equipo) : ['El formulario ha caducado. Vuelve a enviarlo.'];
    if (!$errores) {
        guardar_equipo($conexion, $equipo, $id_cliente, $id);
        guardar_aviso($id === null ? 'Equipo añadido.' : 'Equipo actualizado.');
        header('Location: ver_clientes.php?id=' . $id_cliente);
        exit;
    }
}

$titulo = $id === null ? 'Añadir equipo' : 'Editar equipo';
$css = 'cliente.css';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
<?php if ($cliente === null): ?>
                    <p class="mb-0">Ese cliente o equipo no existe. <a href="listado_clientes.php">Volver al listado</a></p>
<?php else: ?>
                    <h3 class="form-section-title"><?= e($titulo) ?></h3>
                    <p class="form-description">Cliente: <a href="ver_clientes.php?id=<?= $id_cliente ?>"><u><?= e($cliente['Nombre']) ?></u></a></p>

                    <form method="POST">
                        <?= campo_csrf() ?>
                        <?= mostrar_errores($errores) ?>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="Tipo_Equipo">Tipo</label>
                                <select id="Tipo_Equipo" name="Tipo_Equipo" class="form-control form-control-custom select-custom">
<?php foreach (TIPOS_EQUIPO as $tipo): ?>
                                    <option<?= $tipo === $equipo['Tipo_Equipo'] ? ' selected' : '' ?>><?= e($tipo) ?></option>
<?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="Marca">Marca</label>
                                <input type="text" id="Marca" name="Marca" maxlength="100" value="<?= e($equipo['Marca']) ?>" class="form-control form-control-custom" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="Modelo">Modelo</label>
                                <input type="text" id="Modelo" name="Modelo" maxlength="100" value="<?= e($equipo['Modelo']) ?>" class="form-control form-control-custom">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="Num_Serie">Número de serie</label>
                                <input type="text" id="Num_Serie" name="Num_Serie" maxlength="100" value="<?= e($equipo['Num_Serie']) ?>" class="form-control form-control-custom">
                            </div>
                        </div>
                        <div class="clearfix">
                            <a href="ver_clientes.php?id=<?= $id_cliente ?>" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-register">Guardar equipo</button>
                        </div>
                    </form>
<?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
