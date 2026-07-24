<?php
require_once __DIR__ . '/../config/session.php';
if (!isset($pageTitle)) $pageTitle = 'FigureVerse';
if (!isset($basePath)) $basePath = '';
$u = usuarioActual();
$cartCount = 0;
if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $qty) $cartCount += (int)$qty;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?> | FigureVerse</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= $basePath ?>css/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top fv-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $basePath ?>index.php">FIGURE<span>VERSE</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navFV"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navFV">
      <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <a class="nav-link" href="<?= $basePath ?>index.php">Inicio</a>
        <a class="nav-link" href="<?= $basePath ?>catalogo.php">Catálogo</a>
        <a class="nav-link" href="<?= $basePath ?>carrito/index.php">Carrito <span class="badge rounded-pill text-bg-secondary"><?= $cartCount ?></span></a>
        <?php if ($u): ?>
          <a class="nav-link" href="<?= $basePath ?>cuenta/index.php">Mi cuenta</a>
          <a class="nav-link" href="<?= $basePath ?>pedidos/index.php">Pedidos</a>
          <?php if (($u['rol'] ?? '') === 'administrador'): ?>
            <a class="nav-link admin-link" href="<?= $basePath ?>admin/productos.php">Administración</a>
          <?php endif; ?>
          <a class="nav-link" href="<?= $basePath ?>auth/logout.php">Cerrar sesión</a>
        <?php else: ?>
          <a class="nav-link" href="<?= $basePath ?>auth/login.php">Iniciar sesión</a>
          <a class="nav-link" href="<?= $basePath ?>auth/registro.php">Registro</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
