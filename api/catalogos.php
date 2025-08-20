<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Catalogo.php';

require_login();
$user = $_SESSION['user'];
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? ($_POST['action'] ?? '');

try {
    if ($method === 'GET' && $action === 'acciones') {
        $rows = Catalogo::accionesPorCartera((int)$user['id_cartera']);
        json_response(['ok' => true, 'rows' => $rows]);
    }
    if ($method === 'GET' && $action === 'efectos') {
        $id = (int)($_GET['idaccion'] ?? 0);
        json_response(['ok' => true, 'rows' => Catalogo::efectosPorAccion($id)]);
    }
    if ($method === 'GET' && $action === 'motivos') {
        $id = (int)($_GET['idefecto'] ?? 0);
        json_response(['ok' => true, 'rows' => Catalogo::motivosPorEfecto($id)]);
    }
    if ($method === 'GET' && $action === 'contactos') {
        $id = (int)($_GET['idefecto'] ?? 0);
        json_response(['ok' => true, 'rows' => Catalogo::contactosPorEfecto($id)]);
    }
    if ($method === 'GET' && $action === 'telefonos') {
        $doc = trim($_GET['doc'] ?? '');
        if ($doc === '') json_response(['ok' => true, 'rows' => []]);
        json_response(['ok' => true, 'rows' => Catalogo::telefonosPorDoc((int)$user['id_cartera'], $doc)]);
    }

    json_response(['ok' => false, 'error' => 'Acción no soportada'], 400);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => 'Error: ' . $e->getMessage()], 500);
}
