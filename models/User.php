<?php
require_once __DIR__ . '/Database.php';

/**
 * Modelo de Usuario (ODS.Personal)
 * Fix 07002: usar placeholders únicos (:u1, :u2)
 */
class User {
    public static function authenticate(string $usuario, string $passwordPlain): ?array {
        $pdo = Database::connection();
        $sql = "SELECT TOP 1 IDPERSONAL, USUARIO, PASSWORD, NOMBRES, APELLIDOS, id_cartera
                  FROM ODS.Personal
                 WHERE IDESTADO = 1
                   AND (USUARIO = :u1 OR TRY_CAST(DOC AS VARCHAR(50)) = :u2)";
        $st = $pdo->prepare($sql);
        $st->execute([':u1' => $usuario, ':u2' => $usuario]);
        $row = $st->fetch();
        if (!$row) return null;

        $hashInput = md5($passwordPlain); // compatibilidad
        if (!hash_equals($row['PASSWORD'], $hashInput)) return null;

        return [
            'IDPERSONAL' => (int)$row['IDPERSONAL'],
            'USUARIO'    => $row['USUARIO'],
            'NOMBRES'    => $row['NOMBRES'],
            'APELLIDOS'  => $row['APELLIDOS'],
            'id_cartera' => (int)$row['id_cartera'],
        ];
    }
}
