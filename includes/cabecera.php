<?php
// Parte superior común: <head>, barra superior y menú lateral.
// Antes de incluirlo, la página define $titulo y, si los necesita, $css y $usa_tablas.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title><?= e($titulo) ?> - JKVAM</title>

    <link rel="apple-touch-icon" sizes="180x180" href="vendors/images/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="vendors/images/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="vendors/images/favicon-16x16.png" />

    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="vendors/styles/core.css" />
    <link rel="stylesheet" href="vendors/styles/icon-font.min.css" />
<?php if (!empty($usa_tablas)): ?>
    <link rel="stylesheet" href="src/plugins/datatables/css/dataTables.bootstrap4.min.css" />
    <link rel="stylesheet" href="src/plugins/datatables/css/responsive.bootstrap4.min.css" />
<?php endif; ?>
    <link rel="stylesheet" href="vendors/styles/style.css" />
    <link rel="stylesheet" href="<?= recurso('css/comun.css') ?>" />
<?php if (!empty($css)): ?>
    <link rel="stylesheet" href="<?= recurso("css/$css") ?>" />
<?php endif; ?>
</head>
<body>
    <div class="pre-loader">
        <div class="pre-loader-box">
            <div class="loader-logo">
                <img src="logojkvam.png" alt="" />
            </div>
            <div class="loader-progress" id="progress_div">
                <div class="bar" id="bar1"></div>
            </div>
            <div class="percent" id="percent1">0%</div>
            <div class="loading-text">Cargando...</div>
        </div>
    </div>

    <div class="header">
        <div class="header-left">
            <div class="menu-icon bi bi-list"></div>
            <div class="header-search ml-3">
                <form>
                    <div class="form-group mb-0 position-relative">
                        <input type="text" class="form-control search-input" placeholder="🔎 Buscar..." />
                    </div>
                </form>
            </div>
        </div>
        <div class="header-right">
            <div class="user-info-dropdown">
                <div class="dropdown">
                    <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <span class="user-icon">
                            <img src="fotoperfil.png" alt="" />
                        </span>
                        <span class="user-name"><?= e($_SESSION['nombre']) ?></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                        <a class="dropdown-item" href="mi_contrasena.php"><i class="dw dw-padlock1"></i> Cambiar contraseña</a>
                        <form action="cerrar_sesion.php" method="POST">
                            <?= campo_csrf() ?>
                            <button type="submit" class="dropdown-item"><i class="dw dw-logout"></i> Cerrar sesión</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="left-side-bar">
        <div class="brand-logo">
            <a href="listado_de_tickets.php">
                <img src="logojkvam.png" alt="JKVAM" class="light-logo" />
            </a>
            <div class="close-sidebar" data-toggle="left-sidebar-close">
                <i class="ion-close-round"></i>
            </div>
        </div>
        <div class="menu-block customscroll">
            <div class="sidebar-menu">
                <ul id="accordion-menu">
                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon bi bi-house"></span><span class="mtext">Menú</span>
                        </a>
                        <ul class="submenu">
                            <li><a href="listado_de_tickets.php">Listado de tickets</a></li>
                            <li><a href="crear_ticket.php">Crear ticket</a></li>
                            <li><a href="listado_clientes.php">Listado de clientes</a></li>
                            <li><a href="crear_cliente.php">Crear cliente</a></li>
<?php if (es_admin()): ?>
                            <li><a href="listado_facturas.php">Facturas</a></li>
                            <li><a href="listado_tecnicos.php">Técnicos</a></li>
<?php endif; ?>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="mobile-menu-overlay"></div>

