// Líneas y totales del formulario de factura.
// Los totales son orientativos: los definitivos los calcula el servidor.
$(function () {
    var $lineas = $('#lineas');
    if (!$lineas.length) {
        return;
    }

    function centimos(valor) {
        return Math.round(parseFloat(valor || 0) * 100) || 0;
    }

    function euros(valor) {
        return (valor / 100).toLocaleString('es-ES', {
            minimumFractionDigits: 2, maximumFractionDigits: 2, useGrouping: true,
        }) + ' €';
    }

    function calcular() {
        var base = 0;
        $lineas.find('tr').each(function () {
            var cantidad = centimos($(this).find('[name="Cantidad[]"]').val());
            var precio = centimos($(this).find('[name="Precio[]"]').val());
            var total = Math.round(cantidad * precio / 100);
            $(this).find('.total-linea').text(euros(total));
            base += total;
        });
        var iva = Math.round(base * 21 / 100);
        $('#base').text(euros(base));
        $('#iva').text(euros(iva));
        $('#total').text(euros(base + iva));

        var numero = $lineas.find('tr').length;
        $('.quitar-linea').prop('disabled', numero === 1);
        $('#anadir-linea').prop('disabled', numero >= $lineas.data('maximo'));
    }

    $('#anadir-linea').on('click', function () {
        var $nueva = $lineas.find('tr').first().clone();
        $nueva.find('[name="Concepto[]"], [name="Precio[]"]').val('');
        $nueva.find('[name="Cantidad[]"]').val('1');
        $lineas.append($nueva);
        $nueva.find('input').first().trigger('focus');
        calcular();
    });

    $lineas.on('click', '.quitar-linea', function () {
        $(this).closest('tr').remove();
        calcular();
    });
    $lineas.on('input', 'input', calcular);

    // Evita emitir dos veces con un doble clic
    $('#form-factura').on('submit', function () {
        $(this).find('[type="submit"]').prop('disabled', true);
    });

    calcular();
});
