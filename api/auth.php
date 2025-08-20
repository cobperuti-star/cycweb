<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../models/User.php';

$action = $_GET['action'] ?? ($_POST['action'] ?? '');

try {
    if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $u = trim($_POST['usuario'] ?? '');
        $p = trim($_POST['password'] ?? '');
        if ($u === '' || $p === '') json_response(['ok' => false, 'error' => 'Usuario y contraseña requeridos'], 422);

        $user = User::authenticate($u, $p);
        if (!$user) json_response(['ok' => false, 'error' => 'Credenciales inválidas'], 401);

        $_SESSION['user'] = $user;
        json_response(['ok' => true]);
    }

    if ($action === 'logout') {
        // destruir sesión y redirigir al login si es navegación directa
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();

        // Si es petición AJAX espera JSON; si es navegación normal, redirige
        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
                  || (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);
        if ($isAjax) {
            json_response(['ok' => true]);
        } else {
            header('Location: ' . BASE_URL . '/index.php?route=login');
            exit;
        }
    }

    json_response(['ok' => false, 'error' => 'Acción no soportada'], 400);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => $e->getMessage()], 500);
}
