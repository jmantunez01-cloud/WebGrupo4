<?php
// Plantilla de configuración. Este archivo SÍ se sube a GitHub: no pongas datos reales.
// En cada entorno (XAMPP, InfinityFree, AWS), cópialo como config.php y rellénalo.

return [
    'servidor'  => 'servidor_mysql',
    'usuario'   => 'usuario_mysql',
    'password'  => 'contraseña_mysql',
    'basedatos' => 'nombre_base_datos',
    'puerto'    => 3306,
    // Opcional, para RDS: certificado con el que cifrar la conexión
    // 'ssl_ca' => '/etc/pki/rds/global-bundle.pem',
];
