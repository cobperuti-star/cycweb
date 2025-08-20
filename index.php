<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/session.php';

$route = $_GET['route'] ?? 'dashboard';

switch ($route) {
    case 'login':
        require __DIR__ . '/controllers/AuthController.php';
        (new AuthController())->login();
        break;
    case 'dashboard':
        require __DIR__ . '/controllers/DashboardController.php';
        (new DashboardController())->index();
        break;
    default:
        require __DIR__ . '/views/layouts/header.php';
        require __DIR__ . '/views/errors/404.php';
        require __DIR__ . '/views/layouts/footer.php';
        break;
}
