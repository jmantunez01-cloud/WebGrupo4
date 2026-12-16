    <script src="vendors/scripts/core.js"></script>
    <script src="vendors/scripts/script.min.js"></script>
    <script src="vendors/scripts/process.js"></script>
    <script src="vendors/scripts/layout-settings.js"></script>
<?php if (!empty($usa_tablas)): ?>
    <script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
    <script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
    <script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
    <script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
    <script src="<?= recurso('js/tablas.js') ?>"></script>
<?php endif; ?>
<?php if (!empty($js)): ?>
    <script src="<?= recurso("js/$js") ?>"></script>
<?php endif; ?>
</body>
</html>
