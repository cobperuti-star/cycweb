<?php
$csrf = csrf_token();
?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h5 class="mb-0">Dashboard</h5>
    <small class="text-muted">Usuario: <?= e($user['NOMBRES'] . ' ' . $user['APELLIDOS']) ?></small><br>
    <?php if ($cartera): ?>
      <small class="text-muted">Cartera asignada: <strong><?= e($cartera['idCartera']) ?> - <?= e($cartera['Cartera']) ?></strong> (tabla: <code><?= e($cartera['NombreTablaC']) ?></code>)</small>
    <?php else: ?>
      <small class="text-danger">Cartera no encontrada</small>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div id="gridCartera"></div>
  </div>
</div>

<?php include __DIR__ . '/gestion_modal.php'; ?>

<script>
window.CSRF_TOKEN = "<?= e($csrf) ?>";
</script>
