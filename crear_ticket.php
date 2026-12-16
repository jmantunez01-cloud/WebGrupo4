<?php
require_once __DIR__ . '/includes/sesion.php';
exigir_login();

$titulo = 'Crear ticket';
$css = 'ticket.css';
require __DIR__ . '/includes/cabecera.php';
?>
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                
                <div class="pd-20 card-box mb-30">
                    <div class="status-stepper d-flex mb-30">
                        <div class="step active">Nuevo</div>
                        <div class="step">En Progreso</div>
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
                                        <input class="form-control" type="text" value="INC3351033" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label text-danger">* Solicitante <i class="icon-copy dw dw-question"></i></label>
                                    <div class="col-sm-8">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Buscar usuario...">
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
                                            <input type="text" class="form-control">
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
                                            <input type="text" class="form-control">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><i class="dw dw-search2"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Estado</label>
                                    <div class="col-sm-8">
                                        <select class="custom-select form-control">
                                            <option selected>Nuevo</option>
                                            <option>En curso</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Impacto</label>
                                    <div class="col-sm-8">
                                        <select class="custom-select form-control">
                                            <option>4 - Bajo</option>
                                            <option>3 - Medio</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Prioridad</label>
                                    <div class="col-sm-8">
                                        <input class="form-control" type="text" value="4 - Baja" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Asignado a</label>
                                    <div class="col-sm-8">
                                        <div class="input-group">
                                            <input type="text" class="form-control">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><i class="dw dw-search2"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label text-danger">* Resumen</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="text" placeholder="Breve descripción de la incidencia">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Descripción</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="tab mt-30">
                            <ul class="nav nav-tabs customtab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#notes" role="tab">Notas</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#related" role="tab">Registros Relacionados</a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="notes" role="tabpanel">
                                    <div class="pd-20 bg-light" style="border: 1px solid #dee2e6; border-top: none;">
                                        <textarea class="form-control" placeholder="Escriba notas internas aquí..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <hr>
                                <button type="submit" class="btn btn-create-ticket">
                                    <i class="bi bi-plus-circle-fill mr-2"></i> <a href="info_ticket.php">CREAR TICKET</a>
                                </button>
                                <button type="button" class="btn btn-outline-secondary ml-2" style="padding: 12px 25px; border-radius: 8px;">
                                    <a href="listado_de_tickets.php">Cancelar</a>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/includes/pie.php'; ?>
