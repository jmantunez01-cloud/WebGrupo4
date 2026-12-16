<?php
// Factura lista para imprimir o guardar como PDF: factura.php?id=3
require_once __DIR__ . '/includes/sesion.php';
exigir_admin();
require_once __DIR__ . '/includes/facturas.php';
require_once __DIR__ . '/conexion.php';

$factura = buscar_factura($conexion, filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0);
if ($factura === null) {
    http_response_code(404);
    exit('Esa factura no existe. <a href="listado_facturas.php">Volver al listado</a>');
}
$totales = totales_factura($factura['lineas'], $factura['IVA']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Factura <?= e($factura['Numero']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/png" sizes="32x32" href="vendors/images/favicon-32x32.png" />
    <link rel="stylesheet" href="<?= recurso('css/factura.css') ?>" />
</head>
<body>
    <nav class="acciones">
        <a href="listado_facturas.php">Facturas</a>
        <a href="info_ticket.php?id=<?= (int) $factura['ID_Ticket'] ?>">Ver ticket</a>
        <button type="button" onclick="window.print()">Imprimir o guardar como PDF</button>
    </nav>

    <main class="hoja">
        <header>
            <img src="logojkvam.png" alt="<?= e(EMPRESA['nombre']) ?>" />
            <div class="empresa">
                <strong><?= e(EMPRESA['nombre']) ?></strong>
                CIF: <?= e(EMPRESA['cif']) ?><br>
                <?= e(EMPRESA['direccion']) ?><br>
                <?= e(EMPRESA['ciudad']) ?><br>
                Telf: <?= e(EMPRESA['telefono']) ?><br>
                <?= e(EMPRESA['email']) ?>
            </div>
        </header>

        <section class="cliente">
            <b>CLIENTE:</b> <?= e($factura['Nombre']) ?><br>
            <b>NIF/DNI:</b> <?= e($factura['DNI']) ?><br>
            <b>Dirección:</b> <?= e($factura['Direccion']) ?>
        </section>

        <div class="datos">
            <h1>FACTURA Nº: <?= e($factura['Numero']) ?></h1>
            <span><b>Fecha:</b> <?= date('d/m/Y', strtotime($factura['Fecha'])) ?></span>
        </div>

        <table>
            <thead><tr><th>Concepto / Descripción</th><th>Cant.</th><th>Precio Unit.</th><th>TOTAL</th></tr></thead>
            <tbody>
<?php foreach ($factura['lineas'] as $linea): ?>
                <tr>
                    <td><?= e($linea['Concepto']) ?></td>
                    <td><?= e(rtrim(rtrim(number_format((float) $linea['Cantidad'], 2, ',', '.'), '0'), ',')) ?></td>
                    <td><?= euros(centimos($linea['Precio'])) ?></td>
                    <td><?= euros(total_linea($linea)) ?></td>
                </tr>
<?php endforeach; ?>
<?php if (!$factura['lineas']): ?>
                <tr><td colspan="4">Factura antigua, importada sin conceptos ni importes.</td></tr>
<?php endif; ?>
            </tbody>
        </table>

        <dl class="totales">
            <dt>Base Imponible:</dt><dd><?= euros($totales['base']) ?></dd>
            <dt>IVA (<?= e(rtrim(rtrim(str_replace('.', ',', $factura['IVA']), '0'), ',')) ?> %):</dt><dd><?= euros($totales['iva']) ?></dd>
            <dt class="final">TOTAL A PAGAR:</dt><dd class="final"><?= euros($totales['total']) ?></dd>
        </dl>

        <footer>
            <p><b>FORMA DE PAGO:</b> <?= e(EMPRESA['pago']) ?></p>
            <p><b>GARANTÍA:</b> Según el Real Decreto Legislativo 1/2007, esta reparación tiene una garantía de <b>3 meses</b> sobre la mano de obra y <b>3 años</b> sobre las piezas nuevas sustituidas. La garantía quedará anulada si el equipo es manipulado por terceros o se rompe el precinto de seguridad.</p>
            <p><b>RGPD:</b> De conformidad con el Reglamento (UE) 2016/679, le informamos que sus datos personales han sido tratados para la gestión administrativa y contable del servicio. Puede ejercer sus derechos contactando con nosotros.</p>
            <p class="gracias">Gracias por confiar en <?= e(EMPRESA['nombre']) ?></p>
        </footer>
    </main>
</body>
</html>
