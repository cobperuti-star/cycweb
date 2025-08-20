<?php
require_once __DIR__ . '/Database.php';

/**
 * Inserción de gestiones (ODS.gestion_tmk)
 */
class Gestion {
    public static function insertar(array $data): int {
        $pdo = Database::connection();
        $sql = "INSERT INTO ODS.gestion_tmk
                (fecha_tmk, IDENTIFICADOR, IDEFECTO, IDMOTIVO, IDCONTACTO, OBSERVACION,
                 IDTELEFONO, IDPERSONAL, NOMCONTACTO, fecha_promesa, monto_promesa, ID_CARTERA)
                 OUTPUT INSERTED.id
                 VALUES (GETDATE(), :IDENTIFICADOR, :IDEFECTO, :IDMOTIVO, :IDCONTACTO, :OBSERVACION,
                         :IDTELEFONO, :IDPERSONAL, :NOMCONTACTO, :FECHA_PROMESA, :MONTO_PROMESA, :ID_CARTERA)";
        $st = $pdo->prepare($sql);
        $st->execute([
            ':IDENTIFICADOR' => $data['identificador'],
            ':IDEFECTO'      => $data['idefecto'],
            ':IDMOTIVO'      => $data['idmotivo'],
            ':IDCONTACTO'    => $data['idcontacto'],
            ':OBSERVACION'   => $data['observacion'],
            ':IDTELEFONO'    => $data['idtelefono'],
            ':IDPERSONAL'    => $data['idpersonal'],
            ':NOMCONTACTO'   => $data['nomcontacto'],
            ':FECHA_PROMESA' => $data['fecha_promesa'] ?: null,
            ':MONTO_PROMESA' => $data['monto_promesa'] !== '' ? $data['monto_promesa'] : null,
            ':ID_CARTERA'    => $data['id_cartera'],
        ]);
        $row = $st->fetch();
        return (int)$row['id'];
    }
}
