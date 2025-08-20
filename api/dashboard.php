<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/Cartera.php';

require_login();
$user = $_SESSION['user'];
$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

try {
    if ($action === 'meta') {
        $cartera = Cartera::getCarteraById((int)$user['id_cartera']);
        json_response(['ok' => true, 'user' => $user, 'cartera' => $cartera]);
    }

    if ($action === 'list') {
        $cartera = Cartera::getCarteraById((int)$user['id_cartera']);
        if (!$cartera) json_response(['ok' => false, 'error' => 'Cartera no encontrada'], 404);

        $table = $cartera['NombreTablaC'];
        $cols  = Cartera::getTableColumns($table);

        $draw   = (int)($_GET['draw'] ?? 1);
        $start  = (int)($_GET['start'] ?? 0);
        $length = (int)($_GET['length'] ?? PAGE_SIZE);
        $length = ($length > 0 && $length <= 200) ? $length : PAGE_SIZE;
        $search = trim($_GET['search']['value'] ?? '');

        $orderColIdx = (int)($_GET['order'][0]['column'] ?? 0);
        $orderCol    = $cols[$orderColIdx] ?? (in_array('id', $cols, true) ? 'id' : $cols[0]);
        $orderDir    = $_GET['order'][0]['dir'] ?? 'asc';

        $recordsTotal    = Cartera::countAll($table);
        $recordsFiltered = $search !== '' ? Cartera::countFiltered($table, $search, $cols) : $recordsTotal;
        $data = Cartera::listServerSide($table, $cols, $start, $length, $orderCol, $orderDir, $search);

        json_response([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
            'cols' => $cols,
        ]);
    }

    if ($action === 'detalle') {
        $cartera = Cartera::getCarteraById((int)$user['id_cartera']);
        if (!$cartera) json_response(['ok' => false, 'error' => 'Cartera no encontrada'], 404);
        $table = $cartera['NombreTablaC'];
        $cols  = Cartera::getTableColumns($table);
        $ident = trim($_GET['identificador'] ?? '');
        if ($ident === '') json_response(['ok' => false, 'error' => 'Identificador requerido'], 422);

        $lower = array_map('strtolower', $cols);
        $keyCol = null;
        foreach (['identificador','id'] as $c) {
            $pos = array_search($c, $lower, true);
            if ($pos !== false) { $keyCol = $cols[$pos]; break; }
        }
        if (!$keyCol) json_response(['ok' => false, 'error' => 'No se halló columna identificador'], 500);

        $colList = implode(',', array_map(function($c){ return '['.$c.']'; }, $cols));
        $sql = "SELECT TOP 1 $colList FROM ODS.[$table] WHERE [$keyCol] = :id";
        $pdo = Database::connection();
        $st = $pdo->prepare($sql);
        $st->execute([':id' => $ident]);
        $row = $st->fetch() ?: [];
        json_response(['ok' => true, 'row' => $row, 'cols' => $cols]);
    }

    json_response(['ok' => false, 'error' => 'Acción no soportada'], 400);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => 'Error: ' . $e->getMessage()], 500);
}
