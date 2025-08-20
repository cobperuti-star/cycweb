<?php
/**
 * Configuración general de la app.
 */
// define('APP_NAME', 'CRM Cobranzas');
// define('SESSION_NAME', 'crm_cobranzas');
define('PAGE_SIZE', 50);

define('BASE_PATH', dirname(__DIR__));
$proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
$dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
define('BASE_URL', rtrim("$proto://$host$dir", '/'));
