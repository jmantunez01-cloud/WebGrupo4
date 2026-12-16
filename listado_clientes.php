<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();

$titulo = 'Listado de clientes';
$usa_tablas = true;
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix mb-20">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Listado de Clientes</h4>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover data-table nowrap">
                            <thead>
                                <tr>
                                    <th class="table-plus datatable-nosort">ID Cliente</th> 
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Teléfono</th>
                                    <th>Dirección</th>
                                    <th>Email</th>
                                </tr>
                                <tr class="filter-row">
                                    <th><input type="text" class="form-control form-control-sm search-input" placeholder="Filtrar"></th>
                                    <th><input type="text" class="form-control form-control-sm search-input" placeholder="Filtrar"></th>
                                    <th><input type="text" class="form-control form-control-sm search-input" placeholder="Filtrar"></th>
                                    <th><input type="text" class="form-control form-control-sm search-input" placeholder="Filtrar"></th>
                                    <th><input type="text" class="form-control form-control-sm search-input" placeholder="Filtrar"></th>
                                    <th><input type="text" class="form-control form-control-sm search-input" placeholder="Filtrar"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="table-plus"><a href="ver_clientes.php" style="text-decoration: underline;" target="_blank"><b>000000001</b></a></td>
                                    <td>Victor</td>
                                    <td>Antunez Ansino</td>
                                    <td>644895524</td>
                                    <td>calle karla paton nº 123</td>
                                    <td>victorantunezansino@gmail.com</td>
                                </tr>
                                </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
