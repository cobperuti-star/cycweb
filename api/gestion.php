<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../models/Gestion.php';

require_login();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? ($_POST['action'] ?? '');

try {
    if ($method === 'POST' && $action === 'crear') {
        check_csrf();

        $identificador = trim($_POST['identificador'] ?? '');
        $idefecto      = (int)($_POST['idefecto'] ?? 0);
        $idmotivo      = (int)($_POST['idmotivo'] ?? 0);
        $idcontacto    = (int)($_POST['idcontacto'] ?? 0);
        $idtelefono    = (int)($_POST['idtelefono'] ?? 0);
        $observacion   = trim($_POST['observacion'] ?? '');
        $nomcontacto   = trim($_POST['nomcontacto'] ?? '');
        $fecha_promesa = trim($_POST['fecha_promesa'] ?? '');
        $monto_promesa = trim($_POST['monto_promesa'] ?? '');

        if ($identificador === '' || $idefecto <= 0) {
            json_response(['ok' => false, 'error' => 'Complete los campos obligatorios'], 422);
        }
        if ($fecha_promesa && !is_valid_date($fecha_promesa)) {
            json_response(['ok' => false, 'error' => 'Fecha promesa inválida (Y-m-d)'], 422);
        }
        if ($monto_promesa !== '' && !is_valid_number($monto_promesa)) {
            json_response(['ok' => false, 'error' => 'Monto promesa inválido'], 422);
        }

        $data = [
            'identificador' => $identificador,
            'idefecto'      => $idefecto,
            'idmotivo'      => $idmotivo,
            'idcontacto'    => $idcontacto,
            'idtelefono'    => $idtelefono,
            'observacion'   => $observacion,
            'nomcontacto'   => $nomcontacto,
            'fecha_promesa' => $fecha_promesa ?: null,
            'monto_promesa' => $monto_promesa,
            'idpersonal'    => (int)$_SESSION['user']['IDPERSONAL'],
            'id_cartera'    => (int)$_SESSION['user']['id_cartera'],
        ];

        // La inserción retorna el id generado
        $id = Gestion::insertar($data);
        json_response(['ok' => true, 'id' => $id, 'msg' => 'Gestión registrada correctamente']);
    }

    json_response(['ok' => false, 'error' => 'Acción no soportada'], 400);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => 'Error: ' . $e->getMessage()], 500);
}
