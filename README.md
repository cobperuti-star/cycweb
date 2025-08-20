# CRM Cobranzas (PHP 8 + Azure SQL Server)

Generado automáticamente el 2025-08-20 02:23:11 UTC.

## Requisitos
- PHP 8.0+ con extensión **pdo_sqlsrv** y **sqlsrv** habilitadas.
- Apache/Nginx (ejemplos con Apache).
- Azure SQL Server con esquema **ODS** y tablas indicadas.

## Variables de entorno sugeridas (Apache VirtualHost)
```
SetEnv AZURE_SQL_HOST "tcp:mi-servidor.database.windows.net"
SetEnv AZURE_SQL_PORT "1433"
SetEnv AZURE_SQL_DATABASE "ODS"
SetEnv AZURE_SQL_USER "usuario"
SetEnv AZURE_SQL_PASSWORD "password"
```

## Estructura
Cumple con MVC simple: `controllers/`, `models/`, `views/` y APIs REST en `api/`.
- **Login**: MD5 por compatibilidad (no recomendado, pero requerido).
- **Dashboard**: DataTables server-side leyendo columnas dinámicamente desde `INFORMATION_SCHEMA.COLUMNS` para la tabla de cartera asignada al usuario.
- **Gestión**: Modal con combos dependientes (Acción → Efecto → Motivo/Contacto) y teléfonos por DOC. Inserta en `ODS.gestion_tmk`.

## Seguridad
- Sesiones seguras (httponly, samesite).
- CSRF token en APIs POST.
- Prepared statements en todos los accesos a BD.
- Escape de salidas con `e()`.

## Instalación
1. Copie el contenido del zip al DocumentRoot (por ejemplo, `/var/www/html/crm_cobranzas`).
2. Configure las variables de entorno y habilite `pdo_sqlsrv`.
3. Asegure permisos de lectura del servidor web.
4. Acceda a `http(s)://host/crm_cobranzas/index.php?route=login`.

## Notas
- El sistema usa **ODS.Lista_Tabla_Carteras** para obtener `NombreTablaC` del usuario (`id_cartera`) y consulta `ODS.[NombreTablaC]`.
- Se intenta detectar las columnas `identificador`/`documento` para resaltar y para cargar teléfonos.
- Adapte `models/Gestion.php` si su tabla `gestion_tmk` tiene columnas adicionales obligatorias.
- Para performance en tablas muy grandes, agregue índices a columnas filtrables (`identificador`, `documento`, etc.) y evalúe vistas indexadas.

## Endpoints
- `POST /api/auth.php?action=login` (usuario/password + CSRF)
- `POST /api/auth.php?action=logout`
- `GET  /api/dashboard.php?action=list` (DataTables server-side)
- `GET  /api/catalogos.php?action=acciones|efectos|motivos|contactos|telefonos`
- `POST /api/gestion.php?action=crear` (CSRF)

## Testing rápido
- Modifique consultas según su BD real y pruebe con un usuario válido en `ODS.Personal`.
