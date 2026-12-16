<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();

$titulo = 'Listado de tickets';
$usa_tablas = true;
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix mb-20">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Listado de Tickets</h4>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover data-table nowrap">
                            <thead>
                                <tr>
                                    <th class="table-plus datatable-nosort">Title</th> <th>ID Ticket</th>
                                    <th>Equipo</th>
                                    <th>Tecnico</th>
                                    <th>Estado</th>
                                    <th>Fecha entrada</th>
                                    <th>Descripción fallo</th>
                                </tr>
                                <tr class="filter-row">
                                    <th><input type="text" class="form-control form-control-sm search-input" placeholder="Filtrar"></th>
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
                                    <td class="table-plus">Incidencia</td>
                                    <td><a href="info_ticket.php" style="text-decoration: underline;">000000001</a></td>
                                    <td>Acer Aspire 3 15</td>
                                    <td>Técnico</td>
                                    <td><span class="badge badge-warning">En tramite</span></td>
                                    <td>04/02/2026</td>
                                    <td>No arranca</td>
                                </tr>
                                </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
