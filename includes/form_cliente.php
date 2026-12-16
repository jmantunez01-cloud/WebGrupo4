<?php
// Formulario de cliente, común al alta y a la edición.
// La página define antes $cliente, $errores y $texto_boton.
?>
                    <form method="POST">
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
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label for="Nombre">Nombre Completo / Empresa</label>
                                    <input type="text" id="Nombre" name="Nombre" maxlength="255" value="<?= e($cliente['Nombre']) ?>" class="form-control form-control-custom" placeholder="Nombre del cliente" required>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label for="DNI">DNI / NIF / CIF</label>
                                    <input type="text" id="DNI" name="DNI" maxlength="20" value="<?= e($cliente['DNI']) ?>" class="form-control form-control-custom" placeholder="Identificación fiscal" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label for="Email">Correo Electrónico</label>
                                    <input type="email" id="Email" name="Email" maxlength="255" value="<?= e($cliente['Email']) ?>" class="form-control form-control-custom" placeholder="ejemplo@correo.com">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label for="Telefono">Teléfono de Contacto</label>
                                    <input type="tel" id="Telefono" name="Telefono" maxlength="20" value="<?= e($cliente['Telefono']) ?>" class="form-control form-control-custom" placeholder="Número de teléfono">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="Direccion">Dirección Postal</label>
                            <textarea id="Direccion" name="Direccion" maxlength="255" class="form-control form-control-custom" rows="3" placeholder="Dirección completa..."><?= e($cliente['Direccion']) ?></textarea>
                        </div>

                        <div class="form-group mb-30">
                            <label for="Tipo_cli">Categoría</label>
                            <select id="Tipo_cli" name="Tipo_cli" class="form-control form-control-custom select-custom">
<?php foreach (CATEGORIAS_CLIENTE as $categoria): ?>
                                <option<?= $categoria === $cliente['Tipo_cli'] ? ' selected' : '' ?>><?= e($categoria) ?></option>
<?php endforeach; ?>
                            </select>
                        </div>

                        <div class="clearfix">
                            <button type="submit" class="btn btn-register"><?= e($texto_boton) ?></button>
                        </div>
                    </form>
