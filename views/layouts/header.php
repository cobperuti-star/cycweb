<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../includes/functions.php';
$logged = !empty($_SESSION['user']);
$user   = $_SESSION['user'] ?? null;
?><!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(APP_NAME) ?></title>
  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Grid.js (tabla compacta y responsiva) -->
  <link href="https://unpkg.com/gridjs/dist/theme/mermaid.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/custom.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="logo" width="28" height="28" class="me-2">
      <?= e(APP_NAME) ?>
    </a>
    <div class="d-flex">
      <?php if ($logged): ?>
        <div class="text-white me-3 small">
          <?= e($user['NOMBRES'] . ' ' . $user['APELLIDOS']) ?>
        </div>
        <button id="btnLogout" class="btn btn-sm btn-outline-light">Salir</button>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container-fluid mt-3 mb-5">
