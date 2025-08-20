<?php
require_once __DIR__ . '/BaseController.php';

/** Controlador placeholder (las operaciones se realizan vía API) */
class GestionController extends BaseController {
    public function modal(): void {
        require_login();
        include __DIR__ . '/../views/dashboard/gestion_modal.php';
    }
}
