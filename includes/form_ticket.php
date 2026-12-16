<?php
// Campos comunes al alta y a la ficha del ticket.
// La página define antes $ticket, $listas y $errores, y abre el <form>.

// Opciones de un desplegable a partir de [id => nombre]
$opciones = function (array $lista, int|string|null $elegido): void {
    foreach ($lista as $valor => $nombre) {
        echo '<option value="' . e((string) $valor) . '"' . ($valor === $elegido ? ' selected' : '') . '>' . e($nombre) . "</option>\n";
    }
};
?>
                        <?= campo_csrf() ?>
<?php if ($errores): ?>
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
<?php foreach ($errores as $error): ?>
                                <li><?= e($error) ?></li>
<?php endforeach; ?>
                            </ul>
                        </div>
<?php endif; ?>
                        <div class="row">
                            <div class="col-md-6">
<?php if (isset($ticket['ID_Ticket'])): ?>
                                <div class="form-group row">
                                    <span class="col-sm-4 col-form-label">Número</span>
                                    <div class="col-sm-8 col-form-label"><b><?= e(numero_ticket($ticket)) ?></b></div>
                                </div>
                                <div class="form-group row">
                                    <span class="col-sm-4 col-form-label">Solicitante</span>
                                    <div class="col-sm-8 col-form-label">
                                        <a href="ver_clientes.php?id=<?= (int) $ticket['ID_Cliente'] ?>"><u><?= e($ticket['Cliente']) ?></u></a>
<?php if ($ticket['Telefono']): ?>
                                        <br><?= e($ticket['Telefono']) ?>
<?php endif; ?>
                                    </div>
                                </div>
<?php else: ?>
                                <div class="form-group row">
                                    <label for="ID_Cliente" class="col-sm-4 col-form-label text-danger">* Solicitante</label>
                                    <div class="col-sm-8">
                                        <select id="ID_Cliente" name="ID_Cliente" class="custom-select form-control" required>
                                            <option value="">Elige un cliente</option>
                                            <?php $opciones($listas['clientes'], $ticket['ID_Cliente']); ?>
                                        </select>
                                    </div>
                                </div>
<?php endif; ?>
                                <div class="form-group row">
                                    <label for="ID_Equipo" class="col-sm-4 col-form-label">Equipo</label>
                                    <div class="col-sm-8">
                                        <select id="ID_Equipo" name="ID_Equipo" class="custom-select form-control">
                                            <option value="">Sin equipo</option>
<?php foreach ($listas['equipos'] as $id_equipo => $equipo): ?>
<?php if (!isset($ticket['ID_Ticket']) || $equipo['cliente'] === $ticket['ID_Cliente']): ?>
                                            <option value="<?= $id_equipo ?>" data-cliente="<?= (int) $equipo['cliente'] ?>"<?= $id_equipo === $ticket['ID_Equipo'] ? ' selected' : '' ?>><?= e($equipo['nombre']) ?></option>
<?php endif; ?>
<?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="Ubicacion" class="col-sm-4 col-form-label">Ubicación</label>
                                    <div class="col-sm-8">
                                        <input type="text" id="Ubicacion" name="Ubicacion" maxlength="255" class="form-control" value="<?= e($ticket['Ubicacion']) ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
<?php if (isset($ticket['ID_Ticket'])): ?>
                                <div class="form-group row">
                                    <label for="ID_Estado" class="col-sm-4 col-form-label">Estado</label>
                                    <div class="col-sm-8">
                                        <select id="ID_Estado" name="ID_Estado" class="custom-select form-control">
                                            <?php $opciones($listas['estados'], $ticket['ID_Estado']); ?>
                                        </select>
                                    </div>
                                </div>
<?php endif; ?>
                                <div class="form-group row">
                                    <label for="Categoria" class="col-sm-4 col-form-label">Categoría</label>
                                    <div class="col-sm-8">
                                        <select id="Categoria" name="Categoria" class="custom-select form-control">
                                            <option value="">Sin clasificar</option>
                                            <?php $opciones(array_combine(CATEGORIAS_TICKET, CATEGORIAS_TICKET), $ticket['Categoria']); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="Impacto" class="col-sm-4 col-form-label">Impacto</label>
                                    <div class="col-sm-8">
                                        <select id="Impacto" name="Impacto" class="custom-select form-control">
<?php foreach (IMPACTOS as $nivel => $nombre): ?>
                                            <option value="<?= $nivel ?>" data-prioridad="<?= e(prioridad($nivel)) ?>"<?= $nivel === $ticket['Impacto'] ? ' selected' : '' ?>><?= $nivel ?> - <?= e($nombre) ?></option>
<?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="Prioridad" class="col-sm-4 col-form-label">Prioridad</label>
                                    <div class="col-sm-8">
                                        <input type="text" id="Prioridad" class="form-control" value="<?= e(isset(PRIORIDADES[$ticket['Impacto']]) ? prioridad($ticket['Impacto']) : '') ?>" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="ID_Tecnico" class="col-sm-4 col-form-label">Asignado a</label>
                                    <div class="col-sm-8">
                                        <select id="ID_Tecnico" name="ID_Tecnico" class="custom-select form-control">
                                            <option value="">Sin asignar</option>
                                            <?php $opciones($listas['tecnicos'], $ticket['ID_Tecnico']); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Resumen" class="col-sm-2 col-form-label text-danger">* Resumen</label>
                            <div class="col-sm-10">
                                <input type="text" id="Resumen" name="Resumen" maxlength="255" class="form-control" placeholder="Breve descripción de la incidencia" value="<?= e($ticket['Resumen']) ?>" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="Descripcion" class="col-sm-2 col-form-label">Descripción</label>
                            <div class="col-sm-10">
                                <textarea id="Descripcion" name="Descripcion" maxlength="10000" class="form-control" rows="4"><?= e($ticket['Descripcion']) ?></textarea>
                            </div>
                        </div>
