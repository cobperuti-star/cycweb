<?php
/**
 * Configuración general de la app.
 */
// define('APP_NAME', 'CRM Cobranzas');
// define('SESSION_NAME', 'crm_cobranzas');
// define('PAGE_SIZE', 50);

// define('BASE_PATH', dirname(__DIR__));
// $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
// $host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
// $dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
// define('BASE_URL', rtrim("$proto://$host$dir", '/'));

declare(strict_types=1);

/**
 * Configuración general de la app (segura para HTTPS y proxies tipo Azure).
 * - Usa BASE_ROUTE (solo path) en las vistas/JS para evitar "mixed content".
 * - APP_URL solo cuando realmente necesites URL absoluta.
 */

define('APP_NAME', 'CRM Cobranzas');
define('SESSION_NAME', 'crm_cobranzas');
define('PAGE_SIZE', 50);
date_default_timezone_set('America/Lima');

/** ¿La petición llega por HTTPS? (considera cabeceras de proxy) */
function is_https(): bool {
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') return true;
    if (!empty($_SERVER['REQUEST_SCHEME']) && strtolower($_SERVER['REQUEST_SCHEME']) === 'https') return true;
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') return true;
    if (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) return true;
    return false;
}

/** Origen (esquema + host) tomando en cuenta proxy */
$scheme = is_https() ? 'https' : 'http';
$host   = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? ($_SERVER['HTTP_HOST'] ?? 'localhost');
define('APP_ORIGIN', $scheme . '://' . $host);

/** Ruta base (SOLO path). '' si la app está en raíz. */
$scriptDir = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$baseRoute = ($scriptDir === '/' ? '' : $scriptDir);
define('BASE_ROUTE', $baseRoute);

/** URL base absoluta (solo si la necesitas) */
define('APP_URL', APP_ORIGIN . BASE_ROUTE);

/** Directorio base en filesystem (opcional, por comodidad) */
define('BASE_PATH', dirname(__DIR__));

/** Detección simple de entorno */
$env = 'prod';
if (preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/i', $host)) $env = 'local';
define('APP_ENV', $env);

/** Helpers de rutas relativas para evitar mixed content */
define('API_BASE',    BASE_ROUTE . '/api');
define('ASSETS_BASE', BASE_ROUTE . '/assets');
