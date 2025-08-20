<?php
/**
 * Configuración para Azure SQL Server usando PDO (driver sqlsrv).
 * Recomendado exportar a variables de entorno en el VirtualHost/Apache.
 */
return [
    'host'      => getenv('AZURE_SQL_HOST') ?: 'tcp:sqlservidorc.database.windows.net',
    'port'      => (int)(getenv('AZURE_SQL_PORT') ?: 1433),
    'database'  => getenv('AZURE_SQL_DATABASE') ?: 'ContingenciaBD',
    'username'  => getenv('AZURE_SQL_USER') ?: 'Administrador',
    'password'  => getenv('AZURE_SQL_PASSWORD') ?: 'Qazokm22.',
    'encrypt'   => true,   // Azure -> Encrypt=Yes
    'trust_server_certificate' => false,
    'appname'   => 'CRM Cobranzas',
];
