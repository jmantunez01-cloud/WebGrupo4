<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();
require_once __DIR__ . '/includes/tickets.php';
require_once __DIR__ . '/includes/facturas.php';
require_once __DIR__ . '/conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$ticket = buscar_ticket($conexion, $id);
$errores = [];
$error_nota = '';
$nota = '';

if ($ticket === null) {
    http_response_code(404);
} else {
    $guardado = $ticket; // lo que hay en la base de datos, aunque el formulario tenga errores
    $listas = [
        'clientes' => [$ticket['ID_Cliente'] => $ticket['Cliente']],
        'equipos'  => lista_equipos($conexion),
        'tecnicos' => lista_tecnicos($conexion),
        'estados'  => lista_estados($conexion),
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'nota') {
        $nota = is_string($_POST['nota'] ?? null) ? trim($_POST['nota']) : '';
        if (!csrf_valido()) {
            $error_nota = 'El formulario ha caducado. Vuelve a enviarlo.';
        } elseif ($nota === '' || mb_strlen($nota) > 10000) {
            $error_nota = 'Escribe la nota (máximo 10.000 caracteres).';
        } else {
            anadir_nota($conexion, $id, $_SESSION['id_tecnico'], $nota);
            guardar_aviso('Nota guardada.');
            header('Location: info_ticket.php?id=' . $id);
            exit;
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ticket = leer_ticket($_POST) + $ticket; // + conserva los campos que no se editan
        $errores = csrf_valido()
            ? validar_ticket($ticket, $listas)
            : ['El formulario ha caducado. Vuelve a enviarlo.'];
        if (!$errores) {
            actualizar_ticket($conexion, $guardado, $ticket, $listas, $_SESSION['nombre']);
            guardar_aviso('Cambios guardados.');
            header('Location: info_ticket.php?id=' . $id);
            exit;
        }
    }

    $id_factura = factura_de_ticket($conexion, $id);
    $notas = notas_ticket($conexion, $id);
    $pestanas = [
        'notas'     => ['Notas de trabajo', array_filter($notas, fn($n) => $n['ID_Tecnico'] !== null)],
        'historial' => ['Historial', array_filter($notas, fn($n) => $n['ID_Tecnico'] === null)],
    ];
}

$titulo = $ticket === null ? 'Ticket no encontrado' : numero_ticket($ticket);
$css = 'ticket.css';
$js = 'ticket.js';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <?= mostrar_aviso() ?>
<?php if ($ticket === null): ?>
                <div class="pd-20 card-box mb-30">
                    <p class="mb-0">Ese ticket no existe. <a href="listado_de_tickets.php">Volver al listado</a></p>
                </div>
<?php else: ?>
                <div class="pd-20 card-box mb-30">
                    <div class="status-stepper d-flex mb-30">
<?php foreach ($listas['estados'] as $id_estado => $estado): ?>
                        <div class="step<?= $id_estado === $guardado['ID_Estado'] ? ' active' : '' ?>"><?= e($estado) ?></div>
<?php endforeach; ?>
                    </div>

                    <form method="POST">
<?php require __DIR__ . '/includes/form_ticket.php'; ?>
                        <p class="text-muted">
                            Abierto el <?= fecha_hora($ticket['Fecha_Entrada']) ?><?php if ($ticket['Fecha_Cierre']): ?> · Cerrado el <?= fecha_hora($ticket['Fecha_Cierre']) ?><?php endif; ?>
                        </p>
                        <div class="text-right">
<?php if (es_admin() && $id_factura !== null): ?>
                            <a href="factura.php?id=<?= $id_factura ?>" class="btn btn-info text-white">Ver factura</a>
<?php elseif (es_admin() && in_array($guardado['ID_Estado'], ESTADOS_FACTURABLES, true)): ?>
                            <a href="crear_factura.php?ticket=<?= $id ?>" class="btn btn-info text-white">Facturar</a>
<?php endif; ?>
                            <a href="listado_de_tickets.php" class="btn btn-secondary">Volver</a>
                            <button type="submit" class="btn btn-primary">Actualizar Ticket</button>
                        </div>
                    </form>
                </div>

                <div class="pd-20 card-box mb-30">
                    <div class="tab">
                        <ul class="nav nav-tabs customtab" role="tablist">
<?php foreach ($pestanas as $clave => [$nombre, $lista]): ?>
                            <li class="nav-item">
                                <a class="nav-link<?= $clave === 'notas' ? ' active' : '' ?>" data-toggle="tab" href="#<?= $clave ?>" role="tab"><?= e($nombre) ?> (<?= count($lista) ?>)</a>
                            </li>
<?php endforeach; ?>
                        </ul>
                        <div class="tab-content pt-20">
<?php foreach ($pestanas as $clave => [$nombre, $lista]): ?>
                            <div class="tab-pane fade<?= $clave === 'notas' ? ' show active' : '' ?>" id="<?= $clave ?>" role="tabpanel">
<?php if ($clave === 'notas'): ?>
                                <form method="POST" class="mb-20">
                                    <?= campo_csrf() ?>
                                    <input type="hidden" name="accion" value="nota">
<?php if ($error_nota !== ''): ?>
                                    <div class="alert alert-danger" role="alert"><?= e($error_nota) ?></div>
<?php endif; ?>
                                    <textarea name="nota" class="form-control" rows="2" maxlength="10000" placeholder="Añadir nueva nota de trabajo..." aria-label="Nueva nota" required><?= e($nota) ?></textarea>
                                    <button type="submit" class="btn btn-primary btn-sm mt-10">Guardar Nota</button>
                                </form>
<?php endif; ?>
<?php if (!$lista): ?>
                                <p class="text-muted">Todavía no hay nada.</p>
<?php endif; ?>
<?php foreach ($lista as $entrada): ?>
                                <div class="p-2 border-bottom">
                                    <strong><?= fecha_hora($entrada['Fecha']) ?><?= $entrada['Nombre'] === null ? '' : ' - ' . e($entrada['Nombre']) ?>:</strong>
                                    <?= nl2br(e($entrada['Texto'])) ?>
                                </div>
<?php endforeach; ?>
                            </div>
<?php endforeach; ?>
                        </div>
                    </div>
                </div>
<?php endif; ?>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
