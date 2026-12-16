<?php
// Límite de intentos de acceso fallidos (tabla Intento_Login).
// Se cuenta por usuario e IP a la vez: así nadie puede bloquear
// la cuenta de otra persona fallando a propósito desde otro sitio.

const MINUTOS_BLOQUEO = 15;
const MAX_FALLOS_USUARIO = 5;  // mismo usuario desde la misma IP
const MAX_FALLOS_IP = 20;      // cualquier usuario desde la misma IP

function acceso_bloqueado(mysqli $conexion, string $usuario, string $ip): bool
{
    $consulta = $conexion->prepare(
        'SELECT COUNT(*), COALESCE(SUM(Usuario = ?), 0) FROM Intento_Login
         WHERE IP = ? AND Fecha > NOW() - INTERVAL ' . MINUTOS_BLOQUEO . ' MINUTE'
    );
    $consulta->bind_param('ss', $usuario, $ip);
    $consulta->execute();
    [$fallos_ip, $fallos_usuario] = $consulta->get_result()->fetch_row();

    return $fallos_usuario >= MAX_FALLOS_USUARIO || $fallos_ip >= MAX_FALLOS_IP;
}

function anotar_fallo(mysqli $conexion, string $usuario, string $ip): void
{
    $consulta = $conexion->prepare('INSERT INTO Intento_Login (Usuario, IP) VALUES (?, ?)');
    $consulta->bind_param('ss', $usuario, $ip);
    $consulta->execute();

    // No guardar usuarios e IP más tiempo del necesario
    $conexion->query('DELETE FROM Intento_Login WHERE Fecha < NOW() - INTERVAL 1 DAY');
}

function borrar_fallos(mysqli $conexion, string $usuario, string $ip): void
{
    $consulta = $conexion->prepare('DELETE FROM Intento_Login WHERE Usuario = ? AND IP = ?');
    $consulta->bind_param('ss', $usuario, $ip);
    $consulta->execute();
}
