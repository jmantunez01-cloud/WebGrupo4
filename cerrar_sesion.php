<?php
require_once __DIR__ . '/includes/sesion.php';

// Solo por POST y con token, para que otra web no pueda cerrar la sesión con un enlace
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valido()) {
    $_SESSION = [];
    session_regenerate_id(true);
}

header('Location: index.php');
