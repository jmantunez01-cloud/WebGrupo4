<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();
require_once __DIR__ . '/includes/tickets.php';
require_once __DIR__ . '/conexion.php';

$listas = [
    'clientes' => lista_clientes($conexion),
    'equipos'  => lista_equipos($conexion),
    'tecnicos' => lista_tecnicos($conexion),
    'estados'  => lista_estados($conexion),
];
$ticket = [
    // Permite abrir el formulario con un cliente ya elegido: crear_ticket.php?cliente=2
    'ID_Cliente' => filter_input(INPUT_GET, 'cliente', FILTER_VALIDATE_INT) ?: null,
    'ID_Equipo' => null, 'ID_Tecnico' => null, 'Impacto' => 4, 'Categoria' => null,
    'Ubicacion' => '', 'Resumen' => '', 'Descripcion' => '',
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ticket = leer_ticket($_POST);
    $ticket['ID_Cliente'] = filter_input(INPUT_POST, 'ID_Cliente', FILTER_VALIDATE_INT) ?: null;
    $ticket['ID_Estado'] = 1;

    if (!csrf_valido()) {
        $errores = ['El formulario ha caducado. Vuelve a enviarlo.'];
    } else {
        $errores = validar_ticket($ticket, $listas);
        if (!$errores) {
            $id = crear_ticket($conexion, $ticket, $_SESSION['nombre']);
            guardar_aviso('Ticket creado correctamente.');
            header('Location: info_ticket.php?id=' . $id);
            exit;
        }
    }
}

$titulo = 'Crear ticket';
$css = 'ticket.css';
$js = 'ticket.js';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <h4 class="text-blue h4 mb-20">Crear ticket</h4>
                    <form method="POST">
<?php require __DIR__ . '/includes/form_ticket.php'; ?>
                        <hr>
                        <div class="text-center">
                            <button type="submit" class="btn btn-create-ticket">
                                <i class="bi bi-plus-circle-fill mr-2"></i> CREAR TICKET
                            </button>
                            <a href="listado_de_tickets.php" class="btn btn-outline-secondary ml-2">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
