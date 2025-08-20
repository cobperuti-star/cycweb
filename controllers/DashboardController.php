<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Cartera.php';

/** Muestra dashboard principal */
class DashboardController extends BaseController {
    public function index(): void {
        require_login();
        $user = $_SESSION['user'];
        $cartera = Cartera::getCarteraById((int)$user['id_cartera']);
        $this->render('dashboard/index', [
            'user' => $user,
            'cartera' => $cartera
        ]);
    }
}
