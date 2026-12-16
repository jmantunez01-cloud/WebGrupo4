<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();
require_once __DIR__ . '/conexion.php';

$clientes = $conexion->query(
    'SELECT ID_Cliente, Nombre, DNI, Telefono, Direccion, Email, Tipo_cli FROM Cliente ORDER BY Nombre'
);
$columnas = ['ID', 'Nombre', 'DNI / CIF', 'Teléfono', 'Dirección', 'Email', 'Categoría'];

$titulo = 'Listado de clientes';
$usa_tablas = true;
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <?= mostrar_aviso() ?>

                <div class="pd-20 card-box mb-30">
                    <div class="clearfix mb-20">
                        <h4 class="text-blue h4 pull-left">Listado de Clientes</h4>
                        <a href="crear_cliente.php" class="btn btn-primary pull-right">Crear cliente</a>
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
<?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td><?= (int) $cliente['ID_Cliente'] ?></td>
                                    <td><a href="ver_clientes.php?id=<?= (int) $cliente['ID_Cliente'] ?>"><u><b><?= e($cliente['Nombre']) ?></b></u></a></td>
                                    <td><?= e($cliente['DNI']) ?></td>
                                    <td><?= e($cliente['Telefono']) ?></td>
                                    <td><?= e($cliente['Direccion']) ?></td>
                                    <td><?= e($cliente['Email']) ?></td>
                                    <td><?= e($cliente['Tipo_cli']) ?></td>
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
