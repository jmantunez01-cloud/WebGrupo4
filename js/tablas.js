// Activa DataTables en las tablas con la clase .data-table
$(function () {
    $('.data-table').each(function () {
        var tabla = $(this).DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            orderCellsTop: true, // se ordena con los títulos, no con la fila de filtros
            columnDefs: [{
                targets: 'datatable-nosort',
                orderable: false,
            }],
            order: [],
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Todas']],
            language: {
                lengthMenu: 'Mostrar _MENU_ entradas',
                search: 'Buscar:',
                searchPlaceholder: 'Buscar...',
                info: '_START_-_END_ de _TOTAL_ entradas',
                infoEmpty: 'Sin entradas',
                infoFiltered: '(de _MAX_ en total)',
                zeroRecords: 'Ninguna entrada coincide con la búsqueda',
                emptyTable: 'Todavía no hay datos',
                paginate: {
                    next: '<i class="ion-chevron-right"></i>',
                    previous: '<i class="ion-chevron-left"></i>',
                },
            },
        });

        // Cada casilla de la fila de filtros busca solo en su columna
        $(this).find('.filter-row th').each(function (columna) {
            $(this).find('input').on('input', function () {
                tabla.column(columna).search(this.value).draw();
            });
        });
    });
});
