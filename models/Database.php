<?php
/**
 * Capa de conexión con PDO (sqlsrv).
 */
class Database {
    private static ?PDO $pdo = null;

    public static function connection(): PDO {
        if (!self::$pdo) {
            $cfg = require __DIR__ . '/../config/database.php';
            $server = $cfg['host'] . ',' . (int)$cfg['port'];
            $dsn = "sqlsrv:Server={$server};Database={$cfg['database']};Encrypt=Yes;TrustServerCertificate=" . ($cfg['trust_server_certificate'] ? 'Yes' : 'No') . ";APP={$cfg['appname']}";
            $opts = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // PDO::ATTR_PERSISTENT => true, // opcional
            ];
            self::$pdo = new PDO($dsn, $cfg['username'], $cfg['password'], $opts);
        }
        return self::$pdo;
    }
}
