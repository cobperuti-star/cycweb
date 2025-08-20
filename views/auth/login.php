<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../includes/functions.php';
$csrf = csrf_token();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - <?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/custom.css">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="text-center mb-3">
              <img src="<?= BASE_URL ?>/assets/images/logo.png" width="48" height="48" alt="logo">
              <h5 class="mt-2 mb-0"><?= e(APP_NAME) ?></h5>
              <small class="text-muted">Inicio de sesión</small>
            </div>
            <form id="formLogin">
              <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
              <div class="mb-3">
                <label class="form-label">Usuario o DNI</label>
                <input type="text" name="usuario" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button class="btn btn-primary w-100" type="submit">Ingresar</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const BASE_URL = "<?= BASE_URL ?>";
$(function(){
  $('#formLogin').on('submit', function(e){
    e.preventDefault();
    const data = $(this).serialize() + '&action=login';
    $.post(BASE_URL + '/api/auth.php', data)
      .done(function(resp){
        if (resp.ok) {
          window.location = BASE_URL + '/index.php?route=dashboard';
        } else {
          Swal.fire('Error', resp.error || 'No autorizado', 'error');
        }
      })
      .fail(function(xhr){
        Swal.fire('Error', xhr.responseJSON?.error || 'No autorizado', 'error');
      });
  });
});
</script>
</body>
</html>
