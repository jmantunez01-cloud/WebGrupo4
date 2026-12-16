<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();
require_once __DIR__ . '/includes/clientes.php';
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
                    <a href="crear_ticket.php?cliente=<?= $id ?>" class="btn btn-outline-primary pull-right">Crear ticket</a>
                    <h3 class="form-section-title">Datos Personales</h3>
                    <p class="form-description">Cliente n.º <?= $id ?>, dado de alta el <?= date('d/m/Y', strtotime($cliente['Fecha_Alta'])) ?>.</p>
<?php require __DIR__ . '/includes/form_cliente.php'; ?>
<?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
