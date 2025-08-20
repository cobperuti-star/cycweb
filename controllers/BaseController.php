<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/functions.php';

/** Controlador base con utilidades de renderizado */
class BaseController {
    protected function render(string $view, array $params = []): void {
        extract($params);
        $contentView = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($contentView)) {
            http_response_code(404);
            $contentView = __DIR__ . '/../views/errors/404.php';
        }
        include __DIR__ . '/../views/layouts/header.php';
        include __DIR__ . '/../views/layouts/sidebar.php';
        include $contentView;
        include __DIR__ . '/../views/layouts/footer.php';
    }
}
