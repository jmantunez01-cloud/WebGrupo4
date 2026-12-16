<?php
// Emite la factura de un ticket: crear_factura.php?ticket=2
require_once __DIR__ . '/includes/sesion.php';
exigir_admin();
require_once __DIR__ . '/includes/clientes.php';
require_once __DIR__ . '/includes/tickets.php';
require_once __DIR__ . '/includes/facturas.php';
require_once __DIR__ . '/conexion.php';

$id_ticket = filter_input(INPUT_GET, 'ticket', FILTER_VALIDATE_INT) ?: 0;
$ticket = buscar_ticket($conexion, $id_ticket);
$lineas = [LINEA_VACIA];
$errores = [];
$motivo = null;

if ($ticket === null) {
    http_response_code(404);
    $motivo = 'Ese ticket no existe.';
} else {
    $cliente = buscar_cliente($conexion, $ticket['ID_Cliente']);
    $motivo = motivo_no_facturable($ticket, $cliente, factura_de_ticket($conexion, $id_ticket));
}

if ($motivo === null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $lineas = leer_lineas($_POST);
    $errores = csrf_valido() ? validar_lineas($lineas) : ['El formulario ha caducado. Vuelve a enviarlo.'];
    if (!$errores) {
        $id_factura = emitir_factura($conexion, $id_ticket, $cliente, $lineas, $_SESSION['nombre']);
        if ($id_factura !== null) {
            header('Location: factura.php?id=' . $id_factura);
            exit;
        }
        $motivo = 'Este ticket ya tiene una factura.';
    }
    $lineas = $lineas ?: [LINEA_VACIA];
}

$titulo = 'Crear factura';
$css = 'cliente.css';
$js = 'factura.js';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <h3 class="form-section-title">Crear factura</h3>
<?php if ($motivo !== null): ?>
                    <p><?= e($motivo) ?></p>
                    <a href="<?= $ticket === null ? 'listado_de_tickets.php' : 'info_ticket.php?id=' . $id_ticket ?>" class="btn btn-secondary">Volver</a>
<?php else: ?>
                    <p class="form-description">
                        Ticket <a href="info_ticket.php?id=<?= $id_ticket ?>"><u><?= e(numero_ticket($ticket)) ?></u></a>: <?= e($ticket['Resumen']) ?>
                    </p>
                    <p>
                        <b><?= e($cliente['Nombre']) ?></b> · <?= e($cliente['DNI']) ?><br>
                        <?= e($cliente['Direccion']) ?><br>
                        <small class="text-muted">Si algún dato no es correcto, <a href="ver_clientes.php?id=<?= (int) $ticket['ID_Cliente'] ?>"><u>corrígelo en la ficha del cliente</u></a> antes de emitir la factura.</small>
                    </p>

                    <form method="POST" id="form-factura">
                        <?= campo_csrf() ?>
                        <?= mostrar_errores($errores) ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead><tr><th>Concepto</th><th style="width: 120px">Cantidad</th><th style="width: 150px">Precio (€)</th><th style="width: 130px">Total</th><th style="width: 60px"></th></tr></thead>
                                <tbody id="lineas" data-maximo="<?= MAX_LINEAS_FACTURA ?>">
<?php foreach ($lineas as $linea): ?>
                                    <tr>
                                        <td><input type="text" name="Concepto[]" maxlength="255" class="form-control" aria-label="Concepto" placeholder="Mano de obra, material..." value="<?= e($linea['Concepto']) ?>" required></td>
                                        <td><input type="number" name="Cantidad[]" min="0.01" max="999999.99" step="0.01" class="form-control" aria-label="Cantidad" value="<?= e($linea['Cantidad']) ?>" required></td>
                                        <td><input type="number" name="Precio[]" min="0" max="99999999.99" step="0.01" class="form-control" aria-label="Precio" value="<?= e($linea['Precio']) ?>" required></td>
                                        <td class="total-linea text-right align-middle"></td>
                                        <td><button type="button" class="btn btn-outline-danger btn-sm quitar-linea" aria-label="Quitar línea">&times;</button></td>
                                    </tr>
<?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" id="anadir-linea" class="btn btn-outline-primary btn-sm">Añadir línea</button>

                        <div class="text-right">
                            Base imponible: <b id="base"></b><br>
                            IVA (21 %): <b id="iva"></b><br>
                            <span class="h5">Total: <b id="total"></b></span>
                        </div>
                        <hr>
                        <p class="text-muted">Una vez emitida, la factura no se puede modificar.</p>
                        <div class="clearfix">
                            <a href="info_ticket.php?id=<?= $id_ticket ?>" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-register">Emitir factura</button>
                        </div>
                    </form>
<?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
