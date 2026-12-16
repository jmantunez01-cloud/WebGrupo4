<?php
// Emisión y consulta de facturas. Solo para administradores.
// Los importes se calculan en céntimos (enteros) para no perder precisión.
// Una factura emitida no se modifica: no hay funciones para editarla ni borrarla.

const EMPRESA = [
    'nombre'    => 'JKVAM SOLUTIONS',
    'cif'       => 'B-12345678',
    'direccion' => 'C/ Informática, 42, Polígono Tecnológico',
    'ciudad'    => '28000, Madrid',
    'telefono'  => '91 123 45 67',
    'email'     => 'soporte@jkvamsolutions.com',
    'pago'      => 'Transferencia bancaria a BBVA: ES98 0182 1234 56 0200000000',
];

const ESTADOS_FACTURABLES = [4, 5]; // Resuelto y Cerrado
const MAX_LINEAS_FACTURA = 50;
const LINEA_VACIA = ['Concepto' => '', 'Cantidad' => '1', 'Precio' => ''];

// '40.5' => 4050. Espera un número ya validado, con punto decimal.
function centimos(string $numero): int
{
    [$entero, $decimales] = explode('.', $numero . '.');
    return (int) $entero * 100 + (int) str_pad(substr($decimales, 0, 2), 2, '0');
}

function euros(int $centimos): string
{
    return number_format($centimos / 100, 2, ',', '.') . ' €';
}

function total_linea(array $linea): int
{
    return intdiv(centimos($linea['Cantidad']) * centimos($linea['Precio']) + 50, 100);
}

function totales_factura(array $lineas, string $iva): array
{
    $base = array_sum(array_map('total_linea', $lineas));
    $cuota = intdiv($base * centimos($iva) + 5000, 10000);
    return ['base' => $base, 'iva' => $cuota, 'total' => $base + $cuota];
}

// Une las columnas Concepto[], Cantidad[] y Precio[] en líneas; ignora las que están en blanco
function leer_lineas(array $post): array
{
    $lineas = [];
    $conceptos = is_array($post['Concepto'] ?? null) ? $post['Concepto'] : [];
    foreach (array_slice(array_keys($conceptos), 0, MAX_LINEAS_FACTURA + 1) as $i) {
        $linea = [];
        foreach (array_keys(LINEA_VACIA) as $campo) {
            $valor = $post[$campo][$i] ?? '';
            $linea[$campo] = is_string($valor) ? trim($valor) : '';
        }
        $linea['Cantidad'] = str_replace(',', '.', $linea['Cantidad']);
        $linea['Precio'] = str_replace(',', '.', $linea['Precio']);
        if ($linea['Concepto'] !== '' || $linea['Precio'] !== '') {
            $lineas[] = $linea;
        }
    }
    return $lineas;
}

function validar_lineas(array $lineas): array
{
    if (!$lineas) {
        return ['Añade al menos una línea.'];
    }
    if (count($lineas) > MAX_LINEAS_FACTURA) {
        return ['Una factura no puede tener más de ' . MAX_LINEAS_FACTURA . ' líneas.'];
    }
    $errores = [];
    foreach ($lineas as $i => $linea) {
        $n = $i + 1;
        if ($linea['Concepto'] === '' || mb_strlen($linea['Concepto']) > 255) {
            $errores[] = "Línea $n: el concepto es obligatorio (máximo 255 caracteres).";
        }
        if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/D', $linea['Cantidad']) || centimos($linea['Cantidad']) === 0) {
            $errores[] = "Línea $n: la cantidad debe ser mayor que cero, con dos decimales como máximo.";
        }
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $linea['Precio'])) {
            $errores[] = "Línea $n: el precio no es válido.";
        }
    }
    return $errores;
}

// Motivo por el que no se puede facturar el ticket, o null si se puede
function motivo_no_facturable(array $ticket, ?array $cliente, ?int $id_factura): ?string
{
    if ($id_factura !== null) {
        return 'Este ticket ya tiene una factura.';
    }
    if (!in_array($ticket['ID_Estado'], ESTADOS_FACTURABLES, true)) {
        return 'Solo se pueden facturar tickets en estado Resuelto o Cerrado.';
    }
    if (trim($cliente['Direccion'] ?? '') === '') {
        return 'El cliente no tiene dirección. Añádela en su ficha antes de facturar.';
    }
    return null;
}

function factura_de_ticket(mysqli $conexion, int $id_ticket): ?int
{
    $consulta = $conexion->prepare('SELECT ID_Factura FROM Factura WHERE ID_Ticket = ? ORDER BY ID_Factura LIMIT 1');
    $consulta->bind_param('i', $id_ticket);
    $consulta->execute();
    return $consulta->get_result()->fetch_row()[0] ?? null;
}

// Emite la factura. Devuelve su identificador, o null si otra persona ya facturó el ticket.
function emitir_factura(mysqli $conexion, int $id_ticket, array $cliente, array $lineas, string $autor): ?int
{
    $conexion->begin_transaction();

    // Bloquear el ticket impide que dos personas lo facturen a la vez
    $consulta = $conexion->prepare('SELECT ID_Ticket FROM Tickets WHERE ID_Ticket = ? FOR UPDATE');
    $consulta->bind_param('i', $id_ticket);
    $consulta->execute();
    $consulta->get_result();
    if (factura_de_ticket($conexion, $id_ticket) !== null) {
        $conexion->rollback();
        return null;
    }

    // Numeración correlativa dentro de cada año: F-2026-0001, F-2026-0002...
    // Si dos facturas coincidieran, la clave única de Numero rechazaría la segunda.
    $prefijo = 'F-' . date('Y') . '-';
    $patron = $prefijo . '%';
    $consulta = $conexion->prepare(
        'SELECT COALESCE(MAX(CAST(SUBSTRING(Numero, 8) AS UNSIGNED)), 0) + 1 FROM Factura WHERE Numero LIKE ? FOR UPDATE'
    );
    $consulta->bind_param('s', $patron);
    $consulta->execute();
    $numero = $prefijo . sprintf('%04d', $consulta->get_result()->fetch_row()[0]);

    // Se copian los datos del cliente: la factura no cambia si luego se edita su ficha
    $fecha = date('Y-m-d');
    $consulta = $conexion->prepare(
        'INSERT INTO Factura (Numero, ID_Ticket, Fecha, Nombre, DNI, Direccion) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $consulta->bind_param('sissss', $numero, $id_ticket, $fecha, $cliente['Nombre'], $cliente['DNI'], $cliente['Direccion']);
    $consulta->execute();
    $id_factura = $conexion->insert_id;

    $consulta = $conexion->prepare('INSERT INTO Linea_Factura (ID_Factura, Concepto, Cantidad, Precio) VALUES (?, ?, ?, ?)');
    foreach ($lineas as $linea) {
        $consulta->bind_param('isss', $id_factura, $linea['Concepto'], $linea['Cantidad'], $linea['Precio']);
        $consulta->execute();
    }

    anadir_nota($conexion, $id_ticket, null, "$autor emitió la factura $numero.");
    $conexion->commit();

    return $id_factura;
}

function buscar_factura(mysqli $conexion, int $id): ?array
{
    $consulta = $conexion->prepare('SELECT * FROM Factura WHERE ID_Factura = ?');
    $consulta->bind_param('i', $id);
    $consulta->execute();
    $factura = $consulta->get_result()->fetch_assoc();
    if (!$factura) {
        return null;
    }
    $consulta = $conexion->prepare('SELECT Concepto, Cantidad, Precio FROM Linea_Factura WHERE ID_Factura = ? ORDER BY ID_Linea');
    $consulta->bind_param('i', $id);
    $consulta->execute();
    $factura['lineas'] = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    return $factura;
}
