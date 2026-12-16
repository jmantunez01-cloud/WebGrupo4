<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();
require_once __DIR__ . '/includes/tickets.php';
require_once __DIR__ . '/conexion.php';

$tickets = $conexion->query(
    'SELECT t.ID_Ticket, t.Resumen, t.Impacto, t.ID_Estado, t.Fecha_Entrada,
            c.Nombre AS Cliente, te.Nombre AS Tecnico, es.Nombre_Estado,
            TRIM(CONCAT(eq.Marca, " ", COALESCE(eq.Modelo, ""))) AS Equipo
     FROM Tickets t
     JOIN Cliente c ON c.ID_Cliente = t.ID_Cliente
     JOIN Estado_Tickets es ON es.ID_Estado = t.ID_Estado
     LEFT JOIN Tecnicos te ON te.ID_Tecnico = t.ID_Tecnico
     LEFT JOIN Equipo eq ON eq.ID_Equipo = t.ID_Equipo
     ORDER BY t.Fecha_Entrada DESC, t.ID_Ticket DESC'
);
$columnas = ['Número', 'Resumen', 'Cliente', 'Equipo', 'Técnico', 'Estado', 'Prioridad', 'Entrada'];

$titulo = 'Listado de tickets';
$usa_tablas = true;
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix mb-20">
                        <h4 class="text-blue h4 pull-left">Listado de Tickets</h4>
                        <a href="crear_ticket.php" class="btn btn-primary pull-right">Crear ticket</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover data-table nowrap">
                            <thead>
                                <tr>
<?php foreach ($columnas as $columna): ?>
                                    <th><?= e($columna) ?></th>
<?php endforeach; ?>
                                </tr>
                                <tr class="filter-row">
<?php foreach ($columnas as $columna): ?>
                                    <th><input type="text" class="form-control form-control-sm search-input" placeholder="Filtrar" aria-label="Filtrar por <?= e($columna) ?>"></th>
<?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
<?php foreach ($tickets as $ticket): ?>
                                <tr>
                                    <td><a href="info_ticket.php?id=<?= (int) $ticket['ID_Ticket'] ?>"><u><b><?= e(numero_ticket($ticket)) ?></b></u></a></td>
                                    <td><?= e(mb_strimwidth($ticket['Resumen'], 0, 60, '…')) ?></td>
                                    <td><?= e($ticket['Cliente']) ?></td>
                                    <td><?= e($ticket['Equipo']) ?></td>
                                    <td><?= e($ticket['Tecnico'] ?? 'Sin asignar') ?></td>
                                    <td><span class="badge badge-<?= COLORES_ESTADO[$ticket['ID_Estado']] ?? 'secondary' ?>"><?= e($ticket['Nombre_Estado']) ?></span></td>
                                    <td><?= e(prioridad((int) $ticket['Impacto'])) ?></td>
                                    <td data-order="<?= e($ticket['Fecha_Entrada']) ?>"><?= fecha_hora($ticket['Fecha_Entrada']) ?></td>
                                </tr>
<?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
