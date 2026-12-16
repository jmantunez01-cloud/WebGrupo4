<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();

$titulo = 'Detalle del cliente';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                
                <div class="page-header">
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <h2 class="text-primary h2">Información de Clientes</h2>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="listado_de_tickets.php">Inicio</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Detalles del Cliente</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>

                <div class="pd-20 card-box mb-30">
                    <form>
                        <h4 class="text-blue h4 mb-20">Datos Personales</h4>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Nombre / Empresa</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" value="Juan Pérez García">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">DNI / NIF</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" value="12345678X">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Email</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" value="juan.perez@ejemplo.com" type="email">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Teléfono</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" value="+34 600 000 000" type="tel">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Dirección</label>
                            <div class="col-sm-12 col-md-10">
                                <textarea class="form-control">Calle Falsa 123, Puerta B, 28001 Madrid, España</textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Categoría</label>
                            <div class="col-sm-12 col-md-10">
                                <select class="custom-select col-12">
                                    <option selected>Cliente VIP</option>
                                    <option>Cliente Regular</option>
                                    <option>Nuevo Cliente</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
