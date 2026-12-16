<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();
require_once __DIR__ . '/includes/clientes.php';

$cliente = CLIENTE_VACIO;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente = leer_cliente($_POST);

    if (!csrf_valido()) {
        $errores = ['El formulario ha caducado. Vuelve a enviarlo.'];
    } else {
        require_once __DIR__ . '/conexion.php';
        $errores = guardar_cliente($conexion, $cliente);
        if (!$errores) {
            guardar_aviso('Cliente registrado correctamente.');
            header('Location: ver_clientes.php?id=' . $conexion->insert_id);
            exit;
        }
    }
}

$titulo = 'Crear cliente';
$css = 'cliente.css';
$texto_boton = 'Registrar Cliente';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="page-header">
                    <h2 class="page-title">Gestión de Clientes</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="listado_clientes.php">Clientes</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Añadir Cliente</li>
                        </ol>
                    </nav>
                </div>

                <div class="pd-20 card-box mb-30">
                    <h3 class="form-section-title">Nuevo Registro</h3>
                    <p class="form-description">Ingresa los datos solicitados para dar de alta al cliente en la base de datos.</p>
<?php require __DIR__ . '/includes/form_cliente.php'; ?>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
