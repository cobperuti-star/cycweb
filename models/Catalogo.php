<?php
require_once __DIR__ . '/Database.php';

/**
 * Modelos de catálogos: Acción, Efecto, Motivo, Contacto, Teléfonos.
 */
class Catalogo {
    public static function accionesPorCartera(int $idCartera): array {
        $pdo = Database::connection();
        $sql = "SELECT IDACCION, ACCION
                  FROM ODS.Accion
                 WHERE idcartera = :c AND IDESTADO = 1
                 ORDER BY ACCION";
        $st = $pdo->prepare($sql);
        $st->execute([':c' => $idCartera]);
        return $st->fetchAll();
    }

    public static function efectosPorAccion(int $idAccion): array {
        $pdo = Database::connection();
        $sql = "SELECT IDEFECTO, EFECTO
                  FROM ODS.Efecto
                 WHERE IDACCION = :a AND IDESTADO = 1
                 ORDER BY EFECTO";
        $st = $pdo->prepare($sql);
        $st->execute([':a' => $idAccion]);
        return $st->fetchAll();
    }

    public static function motivosPorEfecto(int $idEfecto): array {
        $pdo = Database::connection();
        $sql = "SELECT IDMOTIVO, MOTIVO
                  FROM ODS.Motivo
                 WHERE IDEFECTO = :e AND IDESTADO = 1
                 ORDER BY MOTIVO";
        $st = $pdo->prepare($sql);
        $st->execute([':e' => $idEfecto]);
        return $st->fetchAll();
    }

    public static function contactosPorEfecto(int $idEfecto): array {
        $pdo = Database::connection();
        $sql = "SELECT IDCONTACTO, CONTACTO
                  FROM ODS.Contacto
                 WHERE IDEFECTO = :e AND IDESTADO = 1
                 ORDER BY CONTACTO";
        $st = $pdo->prepare($sql);
        $st->execute([':e' => $idEfecto]);
        return $st->fetchAll();
    }

    public static function telefonosPorDoc(int $idCartera, string $doc): array {
        $pdo = Database::connection();
        $sql = "SELECT TOP 50 IDTELEFONO, NUMERO
                  FROM ODS.telefonos_actual
                 WHERE ID_CARTERA = :c AND DOC = :d
                 ORDER BY IDTELEFONO DESC";
        $st = $pdo->prepare($sql);
        $st->execute([':c' => $idCartera, ':d' => $doc]);
        return $st->fetchAll();
    }
}
