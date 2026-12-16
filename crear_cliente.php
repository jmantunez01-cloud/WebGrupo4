<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();

$titulo = 'Crear cliente';
$css = 'cliente.css';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                
                <div class="page-header">
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <h2 class="page-title">Gestión de Clientes</h2>
                            <nav aria-label="breadcrumb" role="navigation">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="listado_de_tickets.php">Inicio</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Añadir Cliente</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>

                <div class="pd-20 card-box mb-30">
                    <form action="insertar.php" method="POST">
                        <?= campo_csrf() ?>
                        <h3 class="form-section-title">Nuevo Registro</h3>
                        <p class="form-description">Ingresa los datos solicitados para dar de alta al cliente en la base de datos.</p>

                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label>Nombre Completo / Empresa</label>
                                    <input type="text" name="nombre" class="form-control form-control-custom" placeholder="Nombre del cliente" required>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label>DNI / NIF / CIF</label>
                                    <input type="text" name="dni" class="form-control form-control-custom" placeholder="Identificación fiscal" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label>Correo Electrónico</label>
                                    <input type="email" name="email" class="form-control form-control-custom" placeholder="ejemplo@correo.com">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label>Teléfono de Contacto</label>
                                    <input type="tel" name="telefono" class="form-control form-control-custom" placeholder="Número de teléfono">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Dirección Postal</label>
                            <textarea name="direccion" class="form-control form-control-custom" rows="4" placeholder="Dirección completa..."></textarea>
                        </div>

                        <div class="form-group mb-30">
                            <label>Categoría</label>
                            <select name="tipo_cli" class="form-control form-control-custom select-custom">
                                <option>Cliente VIP</option>
                                <option>Cliente Regular</option>
                                <option>Nuevo Cliente</option>
                            </select>
                        </div>

                        <div class="clearfix">
                            <button type="submit" class="btn btn-register">Registrar Cliente</button>
                        </div>

                    </form>
                </div>
                
                </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
