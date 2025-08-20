<?php
require_once __DIR__ . '/BaseController.php';

/** Muestra vista de login */
class AuthController extends BaseController {
    public function login(): void {
        if (!empty($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/index.php?route=dashboard');
            exit;
        }
        include __DIR__ . '/../views/auth/login.php';
    }
}
