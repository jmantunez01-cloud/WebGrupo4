<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();

$titulo = 'Detalle del ticket';
$css = 'ticket.css';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                
                <div class="pd-20 card-box mb-30">
    <div class="status-stepper d-flex mb-30">
        <div class="step">Nuevo</div>
        <div class="step active">En Progreso</div>
        <div class="step">En Espera</div>
        <div class="step">Resuelto</div>
        <div class="step">Cerrado</div>
        <div class="step">Cancelado</div>
    </div>

    <form>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Número</label>
                    <div class="col-sm-8">
                        <input class="form-control" type="text" value="INC-2026-0417" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label text-danger">* Solicitante <i class="icon-copy dw dw-question"></i></label>
                    <div class="col-sm-8">
                        <div class="input-group">
                            <input type="text" class="form-control" value="Jose Manuel Antunez Gutierrez">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="dw dw-search2"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label text-danger">* Teléfono <i class="icon-copy dw dw-question"></i></label>
                    <div class="col-sm-8">
                        <div class="input-group">
                            <input type="text" class="form-control" value="+34 600 000 000">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="icon-copy dw dw-phone-call"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label text-danger">* Ubicación <i class="icon-copy dw dw-question"></i></label>
                    <div class="col-sm-8">
                        <div class="input-group">
                            <input type="text" class="form-control" value="Oficina Central - Planta 2">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="dw dw-search2"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Categoría</label>
                    <div class="col-sm-8">
                        <select class="custom-select form-control">
                            <option>Software</option>
                            <option selected>Hardware</option>
                            <option>Redes</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Estado</label>
                    <div class="col-sm-8">
                        <select class="custom-select form-control">
                            <option>Nuevo</option>
                            <option selected>En curso</option>
                            <option>Pendiente de proveedor</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Impacto</label>
                    <div class="col-sm-8">
                        <select class="custom-select form-control">
                            <option>1 - Extremo</option>
                            <option selected>2 - Alto</option>
                            <option>3 - Bajo</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Prioridad</label>
                    <div class="col-sm-8">
                        <input class="form-control" type="text" value="2 - Alta" readonly style="background-color: #fff3cd; font-weight: bold;">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label text-primary">Asignado a <i class="icon-copy dw dw-question"></i></label>
                    <div class="col-sm-8">
                        <div class="input-group">
                            <input type="text" class="form-control" value="Técnico de Guardia Nivel 1">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="dw dw-search2"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Abierto el</label>
                    <div class="col-sm-8">
                        <input class="form-control" type="text" value="2026-04-17 12:00:15" readonly>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group row">
            <label class="col-sm-2 col-form-label text-danger">* Resumen</label>
            <div class="col-sm-10">
                <input class="form-control" type="text" value="Portátil no arranca tras actualización de BIOS">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Descripción</label>
            <div class="col-sm-10">
                <textarea class="form-control" rows="3">El usuario reporta que después de aplicar las actualizaciones críticas del sistema, el equipo (Acer Aspire 3) se apaga y al encender muestra pantalla negra. No emite pitidos de error.</textarea>
            </div>
        </div>

        <div class="tab mt-30">
            <ul class="nav nav-tabs customtab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#notes" role="tab">Notas de Trabajo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#history" role="tab">Historial</a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="notes" role="tabpanel">
                    <div class="pd-20 bg-light" style="border: 1px solid #dee2e6; border-top: none;">
                        <div class="mb-10 p-2 border-bottom">
                            <strong>12:05 - Sistema:</strong> Ticket asignado automáticamente al grupo 'Soporte Hardware'.
                        </div>
                        <div class="mb-10 p-2 border-bottom">
                            <strong>12:10 - Técnico:</strong> He contactado con el usuario. Voy a proceder a realizar un drenaje de energía y re-flasheo manual.
                        </div>
                        <textarea class="form-control mt-10" placeholder="Añadir nueva nota de trabajo..."></textarea>
                        <button type="button" class="btn btn-primary btn-sm mt-10">Guardar Nota</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-right mt-20">
            <button type="button" class="btn btn-secondary">Cancelar</button>
            <button type="button" class="btn btn-info text-white">
                <i class="icon-copy dw dw-invoice"></i> <a href="Factura JKVAM Solutions.pdf" target="_blank" class="text-white">Facturación</a>
            </button>
            <button type="submit" class="btn btn-primary">Actualizar Ticket</button>
        </div>
        
    </form>
</div>
                
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
