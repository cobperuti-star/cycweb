<?php if (!empty($_SESSION['user'])): ?>
<div class="row">
  <aside class="col-md-2 mb-3">
    <div class="card">
      <div class="card-body">
        <h6 class="card-title">Menú</h6>
        <ul class="list-unstyled">
          <li><a class="text-decoration-none" href="<?= BASE_URL ?>/index.php?route=dashboard">Dashboard</a></li>
        </ul>
      </div>
    </div>
  </aside>
  <main class="col-md-10">
<?php else: ?>
  <main class="col-md-12">
<?php endif; ?>
