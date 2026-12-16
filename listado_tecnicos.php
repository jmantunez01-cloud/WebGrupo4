<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_admin();
require_once __DIR__ . '/includes/tecnicos.php';

$tecnicos = $conexion->query(
    'SELECT ID_Tecnico, Nombre, Especializacion, Disponibilidad, Usuario, Rol, Password_Hash IS NOT NULL AS Acceso
     FROM Tecnicos ORDER BY Nombre'
);
$columnas = ['Nombre', 'Especialidad', 'Disponibilidad', 'Usuario', 'Rol', 'Acceso'];

$titulo = 'Técnicos';
$usa_tablas = true;
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <?= mostrar_aviso() ?>

                <div class="pd-20 card-box mb-30">
                    <div class="clearfix mb-20">
                        <h4 class="text-blue h4 pull-left">Técnicos</h4>
                        <a href="tecnico.php" class="btn btn-primary pull-right">Añadir técnico</a>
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
<?php foreach ($tecnicos as $tecnico): ?>
                                <tr>
                                    <td><a href="tecnico.php?id=<?= (int) $tecnico['ID_Tecnico'] ?>"><u><b><?= e($tecnico['Nombre']) ?></b></u></a></td>
                                    <td><?= e($tecnico['Especializacion']) ?></td>
                                    <td><?= e($tecnico['Disponibilidad']) ?></td>
                                    <td><?= e($tecnico['Usuario']) ?></td>
                                    <td><?= e(ROLES[$tecnico['Rol']] ?? $tecnico['Rol']) ?></td>
                                    <td><?= $tecnico['Acceso'] ? 'Sí' : 'No' ?></td>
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
