// Formularios de ticket
$(function () {
    var $impacto = $('#Impacto');
    var $cliente = $('#ID_Cliente');
    var $equipo = $('#ID_Equipo');

    // La prioridad sale del impacto; aquí solo se muestra
    $impacto.on('change', function () {
        $('#Prioridad').val($impacto.find(':selected').data('prioridad'));
    });

    // Al crear un ticket, solo se ofrecen los equipos del cliente elegido
    if ($cliente.length) {
        var $equipos = $equipo.find('option[data-cliente]').detach();
        var elegido = $equipos.filter('[selected]').val();

        $cliente.on('change', function () {
            $equipo.find('option[data-cliente]').remove();
            $equipo.append($equipos.filter('[data-cliente="' + $cliente.val() + '"]').clone());
            $equipo.val('');
        }).trigger('change');

        if (elegido) {
            $equipo.val(elegido);
        }
    }
});
