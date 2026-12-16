<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_admin();
require_once __DIR__ . '/includes/tickets.php';
require_once __DIR__ . '/includes/facturas.php';
require_once __DIR__ . '/conexion.php';

$facturas = $conexion->query(
    'SELECT f.ID_Factura, f.Numero, f.Fecha, f.Nombre, f.DNI, f.IVA, f.ID_Ticket, t.Fecha_Entrada,
            COALESCE(SUM(ROUND(l.Cantidad * l.Precio, 2)), 0) AS Base
     FROM Factura f
     JOIN Tickets t ON t.ID_Ticket = f.ID_Ticket
     LEFT JOIN Linea_Factura l ON l.ID_Factura = f.ID_Factura
     GROUP BY f.ID_Factura, f.Numero, f.Fecha, f.Nombre, f.DNI, f.IVA, f.ID_Ticket, t.Fecha_Entrada
     ORDER BY f.Fecha DESC, f.ID_Factura DESC'
);
$columnas = ['Número', 'Fecha', 'Cliente', 'DNI / CIF', 'Ticket', 'Total'];

$titulo = 'Facturas';
$usa_tablas = true;
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <h4 class="text-blue h4">Facturas</h4>
                    <p class="text-muted">Para emitir una factura, abre un ticket resuelto o cerrado y pulsa «Facturar».</p>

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
<?php foreach ($facturas as $factura): ?>
<?php
    $base = centimos($factura['Base']);
    $total = $base + intdiv($base * centimos($factura['IVA']) + 5000, 10000);
?>
                                <tr>
                                    <td><a href="factura.php?id=<?= (int) $factura['ID_Factura'] ?>"><u><b><?= e($factura['Numero']) ?></b></u></a></td>
                                    <td data-order="<?= e($factura['Fecha']) ?>"><?= date('d/m/Y', strtotime($factura['Fecha'])) ?></td>
                                    <td><?= e($factura['Nombre']) ?></td>
                                    <td><?= e($factura['DNI']) ?></td>
                                    <td><a href="info_ticket.php?id=<?= (int) $factura['ID_Ticket'] ?>"><u><?= e(numero_ticket($factura)) ?></u></a></td>
                                    <td data-order="<?= $total ?>" class="text-right"><?= euros($total) ?></td>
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
