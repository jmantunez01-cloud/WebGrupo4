<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();
require_once __DIR__ . '/includes/clientes.php';
require_once __DIR__ . '/includes/equipos.php';
require_once __DIR__ . '/includes/tickets.php';
require_once __DIR__ . '/conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$cliente = buscar_cliente($conexion, $id);
$errores = [];

if ($cliente === null) {
    http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha_alta = $cliente['Fecha_Alta'];
    $cliente = leer_cliente($_POST) + ['Fecha_Alta' => $fecha_alta];

    if (!csrf_valido()) {
        $errores = ['El formulario ha caducado. Vuelve a enviarlo.'];
    } else {
        $errores = guardar_cliente($conexion, $cliente, $id);
        if (!$errores) {
            guardar_aviso('Cambios guardados.');
            header('Location: ver_clientes.php?id=' . $id);
            exit;
        }
    }
}

$titulo = 'Detalle del cliente';
$css = 'cliente.css';
$texto_boton = 'Guardar Cambios';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="page-header">
                    <h2 class="page-title">Información del Cliente</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="listado_clientes.php">Clientes</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detalles del Cliente</li>
                        </ol>
                    </nav>
                </div>

                <?= mostrar_aviso() ?>

                <div class="pd-20 card-box mb-30">
<?php if ($cliente === null): ?>
                    <p class="mb-0">Ese cliente no existe. <a href="listado_clientes.php">Volver al listado</a></p>
<?php else: ?>
                    <h3 class="form-section-title">Datos Personales</h3>
                    <p class="form-description">Cliente n.º <?= $id ?>, dado de alta el <?= date('d/m/Y', strtotime($cliente['Fecha_Alta'])) ?>.</p>
<?php require __DIR__ . '/includes/form_cliente.php'; ?>
<?php endif; ?>
                </div>
<?php if ($cliente !== null): ?>

                <div class="pd-20 card-box mb-30">
                    <div class="clearfix mb-20">
                        <h3 class="form-section-title mt-0 pull-left">Equipos</h3>
                        <a href="equipo.php?cliente=<?= $id ?>" class="btn btn-outline-primary btn-sm pull-right">Añadir equipo</a>
                    </div>
<?php if ($equipos = equipos_cliente($conexion, $id)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead><tr><th>Tipo</th><th>Marca</th><th>Modelo</th><th>N.º de serie</th><th></th></tr></thead>
                            <tbody>
<?php foreach ($equipos as $equipo): ?>
                                <tr>
                                    <td><?= e($equipo['Tipo_Equipo']) ?></td>
                                    <td><?= e($equipo['Marca']) ?></td>
                                    <td><?= e($equipo['Modelo']) ?></td>
                                    <td><?= e($equipo['Num_Serie']) ?></td>
                                    <td><a href="equipo.php?id=<?= (int) $equipo['ID_Equipo'] ?>"><u>Editar</u></a></td>
                                </tr>
<?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
<?php else: ?>
                    <p class="text-muted mb-0">Este cliente no tiene equipos registrados.</p>
<?php endif; ?>
                </div>

                <div class="pd-20 card-box mb-30">
                    <div class="clearfix mb-20">
                        <h3 class="form-section-title mt-0 pull-left">Tickets</h3>
                        <a href="crear_ticket.php?cliente=<?= $id ?>" class="btn btn-outline-primary btn-sm pull-right">Crear ticket</a>
                    </div>
<?php if ($tickets = tickets_cliente($conexion, $id)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead><tr><th>Número</th><th>Resumen</th><th>Estado</th><th>Entrada</th></tr></thead>
                            <tbody>
<?php foreach ($tickets as $ticket): ?>
                                <tr>
                                    <td><a href="info_ticket.php?id=<?= (int) $ticket['ID_Ticket'] ?>"><u><b><?= e(numero_ticket($ticket)) ?></b></u></a></td>
                                    <td><?= e($ticket['Resumen']) ?></td>
                                    <td><span class="badge badge-<?= COLORES_ESTADO[$ticket['ID_Estado']] ?? 'secondary' ?>"><?= e($ticket['Nombre_Estado']) ?></span></td>
                                    <td><?= fecha_hora($ticket['Fecha_Entrada']) ?></td>
                                </tr>
<?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
<?php else: ?>
                    <p class="text-muted mb-0">Este cliente no tiene tickets.</p>
<?php endif; ?>
                </div>
<?php endif; ?>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
