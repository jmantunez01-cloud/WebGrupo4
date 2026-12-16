<?php
// Datos, validación y guardado de tickets, comunes a las páginas de tickets.

// Deben coincidir con la base de datos: ENUM Categoria, Impacto (1-4) y Estado_Tickets
const CATEGORIAS_TICKET = ['Software', 'Hardware', 'Redes'];
const IMPACTOS = [1 => 'Extremo', 2 => 'Alto', 3 => 'Medio', 4 => 'Bajo'];
const PRIORIDADES = [1 => 'Crítica', 2 => 'Alta', 3 => 'Media', 4 => 'Baja'];
const ESTADOS_FINALES = [5, 6]; // Cerrado y Cancelado

const COLORES_ESTADO = [1 => 'primary', 2 => 'warning', 3 => 'secondary', 4 => 'success', 5 => 'dark', 6 => 'danger'];

// La prioridad no se guarda: depende solo del impacto
function prioridad(int $impacto): string
{
    return $impacto . ' - ' . PRIORIDADES[$impacto];
}

// INC-2026-0001: año de entrada e identificador
function numero_ticket(array $ticket): string
{
    return sprintf('INC-%s-%04d', substr($ticket['Fecha_Entrada'], 0, 4), $ticket['ID_Ticket']);
}

function fecha_hora(?string $fecha): string
{
    return $fecha ? date('d/m/Y H:i', strtotime($fecha)) : '';
}

// Listas para los desplegables, con la forma [id => nombre]
function lista_clientes(mysqli $conexion): array
{
    $filas = $conexion->query('SELECT ID_Cliente, Nombre, DNI FROM Cliente ORDER BY Nombre')->fetch_all(MYSQLI_ASSOC);
    $lista = [];
    foreach ($filas as $fila) {
        $lista[$fila['ID_Cliente']] = "{$fila['Nombre']} ({$fila['DNI']})";
    }
    return $lista;
}

function lista_tecnicos(mysqli $conexion): array
{
    $filas = $conexion->query('SELECT ID_Tecnico, Nombre, Especializacion FROM Tecnicos ORDER BY Nombre')->fetch_all(MYSQLI_ASSOC);
    $lista = [];
    foreach ($filas as $fila) {
        $lista[$fila['ID_Tecnico']] = "{$fila['Nombre']} ({$fila['Especializacion']})";
    }
    return $lista;
}

function lista_estados(mysqli $conexion): array
{
    $filas = $conexion->query('SELECT ID_Estado, Nombre_Estado FROM Estado_Tickets ORDER BY ID_Estado')->fetch_all(MYSQLI_ASSOC);
    return array_column($filas, 'Nombre_Estado', 'ID_Estado');
}

// Equipos con su cliente: [id => ['cliente' => id, 'nombre' => texto]]
function lista_equipos(mysqli $conexion): array
{
    $filas = $conexion->query('SELECT ID_Equipo, ID_Cliente, Marca, Modelo, Tipo_Equipo FROM Equipo ORDER BY Marca, Modelo')->fetch_all(MYSQLI_ASSOC);
    $lista = [];
    foreach ($filas as $fila) {
        $lista[$fila['ID_Equipo']] = [
            'cliente' => (int) $fila['ID_Cliente'], // query() devuelve los números como texto
            'nombre'  => trim("{$fila['Marca']} {$fila['Modelo']}") . " ({$fila['Tipo_Equipo']})",
        ];
    }
    return $lista;
}

// Recoge del formulario los campos editables; los desplegables sin elegir quedan en null
function leer_ticket(array $post): array
{
    $texto = fn(string $campo): string => is_string($post[$campo] ?? null) ? trim($post[$campo]) : '';
    $numero = fn(string $campo): ?int => filter_var($post[$campo] ?? null, FILTER_VALIDATE_INT) ?: null;

    return [
        'ID_Equipo'   => $numero('ID_Equipo'),
        'ID_Tecnico'  => $numero('ID_Tecnico'),
        'ID_Estado'   => $numero('ID_Estado'),
        'Impacto'     => $numero('Impacto'),
        'Categoria'   => $texto('Categoria') ?: null,
        'Ubicacion'   => $texto('Ubicacion'),
        'Resumen'     => $texto('Resumen'),
        'Descripcion' => $texto('Descripcion'),
    ];
}

// $listas contiene clientes, equipos, tecnicos y estados
function validar_ticket(array $ticket, array $listas): array
{
    $errores = [];
    if (!isset($listas['clientes'][$ticket['ID_Cliente'] ?? 0])) {
        $errores[] = 'Elige un cliente.';
    }
    if ($ticket['Resumen'] === '' || mb_strlen($ticket['Resumen']) > 255) {
        $errores[] = 'El resumen es obligatorio (máximo 255 caracteres).';
    }
    if (mb_strlen($ticket['Ubicacion']) > 255) {
        $errores[] = 'La ubicación es demasiado larga (máximo 255 caracteres).';
    }
    if (mb_strlen($ticket['Descripcion']) > 10000) {
        $errores[] = 'La descripción es demasiado larga (máximo 10.000 caracteres).';
    }
    if ($ticket['Categoria'] !== null && !in_array($ticket['Categoria'], CATEGORIAS_TICKET, true)) {
        $errores[] = 'La categoría no es válida.';
    }
    if (!isset(IMPACTOS[$ticket['Impacto'] ?? 0])) {
        $errores[] = 'El impacto no es válido.';
    }
    if (!isset($listas['estados'][$ticket['ID_Estado'] ?? 0])) {
        $errores[] = 'El estado no es válido.';
    }
    if ($ticket['ID_Tecnico'] !== null && !isset($listas['tecnicos'][$ticket['ID_Tecnico']])) {
        $errores[] = 'El técnico no es válido.';
    }
    if ($ticket['ID_Equipo'] !== null
        && ($listas['equipos'][$ticket['ID_Equipo']]['cliente'] ?? null) !== $ticket['ID_Cliente']) {
        $errores[] = 'El equipo no pertenece a ese cliente.';
    }
    return $errores;
}

// Los tickets nuevos entran siempre en estado Nuevo (valor por defecto de la tabla)
function crear_ticket(mysqli $conexion, array $t, string $autor): int
{
    $ubicacion = $t['Ubicacion'] ?: null;
    $descripcion = $t['Descripcion'] ?: null;

    $conexion->begin_transaction();
    $consulta = $conexion->prepare(
        'INSERT INTO Tickets (ID_Cliente, ID_Equipo, ID_Tecnico, Categoria, Impacto, Ubicacion, Resumen, Descripcion)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $consulta->bind_param(
        'iiisisss',
        $t['ID_Cliente'], $t['ID_Equipo'], $t['ID_Tecnico'], $t['Categoria'],
        $t['Impacto'], $ubicacion, $t['Resumen'], $descripcion
    );
    $consulta->execute();
    $id = $conexion->insert_id;
    anadir_nota($conexion, $id, null, "$autor creó el ticket.");
    $conexion->commit();

    return $id;
}

// Guarda los cambios y anota en el historial los de estado, técnico e impacto.
// Si algo falla a medias, la transacción sin confirmar se deshace al cerrar la conexión.
function actualizar_ticket(mysqli $conexion, array $antes, array $t, array $listas, string $autor): void
{
    $ubicacion = $t['Ubicacion'] ?: null;
    $descripcion = $t['Descripcion'] ?: null;
    $cerrado = (int) in_array($t['ID_Estado'], ESTADOS_FINALES, true);
    $id = $antes['ID_Ticket'];

    $conexion->begin_transaction();
    // La fecha de cierre se pone al cerrar o cancelar, y se quita si se reabre
    $consulta = $conexion->prepare(
        'UPDATE Tickets SET ID_Equipo = ?, ID_Tecnico = ?, ID_Estado = ?, Categoria = ?, Impacto = ?,
                Ubicacion = ?, Resumen = ?, Descripcion = ?,
                Fecha_Cierre = IF(? = 1, COALESCE(Fecha_Cierre, NOW()), NULL)
         WHERE ID_Ticket = ?'
    );
    $consulta->bind_param(
        'iiisisssii',
        $t['ID_Equipo'], $t['ID_Tecnico'], $t['ID_Estado'], $t['Categoria'], $t['Impacto'],
        $ubicacion, $t['Resumen'], $descripcion, $cerrado, $id
    );
    $consulta->execute();

    $cambios = [];
    if ($antes['ID_Estado'] !== $t['ID_Estado']) {
        $cambios[] = "estado de «{$listas['estados'][$antes['ID_Estado']]}» a «{$listas['estados'][$t['ID_Estado']]}»";
    }
    if ($antes['ID_Tecnico'] !== $t['ID_Tecnico']) {
        $nombre = fn(?int $tecnico): string => $tecnico === null ? 'sin asignar' : $listas['tecnicos'][$tecnico];
        $cambios[] = "técnico de «{$nombre($antes['ID_Tecnico'])}» a «{$nombre($t['ID_Tecnico'])}»";
    }
    if ($antes['Impacto'] !== $t['Impacto']) {
        $cambios[] = 'impacto de «' . IMPACTOS[$antes['Impacto']] . '» a «' . IMPACTOS[$t['Impacto']] . '»';
    }
    foreach ($cambios as $cambio) {
        anadir_nota($conexion, $id, null, "$autor cambió el $cambio.");
    }
    $conexion->commit();
}

// $id_tecnico null = nota del sistema (historial)
function anadir_nota(mysqli $conexion, int $id_ticket, ?int $id_tecnico, string $texto): void
{
    $consulta = $conexion->prepare('INSERT INTO Nota_Ticket (ID_Ticket, ID_Tecnico, Texto) VALUES (?, ?, ?)');
    $consulta->bind_param('iis', $id_ticket, $id_tecnico, $texto);
    $consulta->execute();
}

function notas_ticket(mysqli $conexion, int $id_ticket): array
{
    $consulta = $conexion->prepare(
        'SELECT n.Texto, n.Fecha, n.ID_Tecnico, t.Nombre
         FROM Nota_Ticket n LEFT JOIN Tecnicos t ON t.ID_Tecnico = n.ID_Tecnico
         WHERE n.ID_Ticket = ? ORDER BY n.Fecha DESC, n.ID_Nota DESC'
    );
    $consulta->bind_param('i', $id_ticket);
    $consulta->execute();
    return $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
}

function tickets_cliente(mysqli $conexion, int $id_cliente): array
{
    $consulta = $conexion->prepare(
        'SELECT t.ID_Ticket, t.Resumen, t.ID_Estado, t.Fecha_Entrada, es.Nombre_Estado
         FROM Tickets t JOIN Estado_Tickets es ON es.ID_Estado = t.ID_Estado
         WHERE t.ID_Cliente = ? ORDER BY t.Fecha_Entrada DESC, t.ID_Ticket DESC'
    );
    $consulta->bind_param('i', $id_cliente);
    $consulta->execute();
    return $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
}

function buscar_ticket(mysqli $conexion, int $id): ?array
{
    $consulta = $conexion->prepare(
        'SELECT t.*, c.Nombre AS Cliente, c.Telefono
         FROM Tickets t JOIN Cliente c ON c.ID_Cliente = t.ID_Cliente
         WHERE t.ID_Ticket = ?'
    );
    $consulta->bind_param('i', $id);
    $consulta->execute();
    return $consulta->get_result()->fetch_assoc() ?: null;
}
