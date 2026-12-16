// Activa DataTables en las tablas con la clase .data-table
$(function () {
    $('.data-table').DataTable({
        scrollCollapse: true,
        autoWidth: false,
        responsive: true,
        columnDefs: [{
            targets: 'datatable-nosort',
            orderable: false,
        }],
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        language: {
            info: '_START_-_END_ de _TOTAL_ entradas',
            searchPlaceholder: 'Buscar...',
            paginate: {
                next: '<i class="ion-chevron-right"></i>',
                previous: '<i class="ion-chevron-left"></i>',
            },
        },
    });
});
