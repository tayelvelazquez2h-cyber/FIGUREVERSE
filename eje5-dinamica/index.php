<?php
require __DIR__ . '/config/conexion.php';
$pageTitle = 'Inicio';
$basePath = '';
$stmt = $pdo->query("
SELECT p.*, i.stock, l.nombre AS linea, m.nombre AS marca, f.nombre AS franquicia, c.nombre AS categoria
FROM producto p
JOIN inventario i ON i.id_producto=p.id_producto
JOIN linea l ON l.id_linea=p.id_linea
JOIN marca m ON m.id_marca=l.id_marca
JOIN franquicia f ON f.id_franquicia=p.id_franquicia
JOIN categoria c ON c.id_categoria=p.id_categoria
WHERE p.destacado=1
ORDER BY p.id_producto DESC
LIMIT 4
");
$productos = $stmt->fetchAll();
include __DIR__ . '/partials/header.php';
?>
<header class="hero">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="badge text-bg-dark mb-3">TIENDA DE COLECCIONABLES</span>
        <h1>Encuentra tu próxima <span class="accent">pieza de colección</span></h1>
        <p class="lead text-secondary">Figuras de acción, model kits, estatuas y coleccionables.</p>
        <a class="btn btn-primary btn-lg" href="catalogo.php">Explorar catálogo</a>
      </div>
      <div class="col-lg-5">
        <div class="card p-5 text-center"><div style="font-size:7rem">🦸</div><p class="text-secondary mb-0">Imagen principal provisional</p></div>
      </div>
    </div>
  </div>
</header>
<section class="py-5">
<div class="container">
  <div class="d-flex justify-content-between align-items-end mb-3"><h2>Productos destacados</h2><a href="catalogo.php">Ver catálogo →</a></div>
  <div class="row g-4">
  <?php foreach($productos as $p): ?>
    <div class="col-md-6 col-lg-3">
      <div class="card h-100">
        <div class="product-img">
          <?php if(!empty($p['imagen']) && file_exists(__DIR__ . '/' . $p['imagen'])): ?>
            <img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
          <?php else: ?><span class="placeholder-img">📦</span><?php endif; ?>
        </div>
        <div class="card-body">
          <span class="badge-state"><?= htmlspecialchars($p['estado']) ?></span>
          <h5 class="mt-2"><?= htmlspecialchars($p['nombre']) ?></h5>
          <p class="text-secondary small"><?= htmlspecialchars($p['marca']) ?> · <?= htmlspecialchars($p['franquicia']) ?></p>
          <strong>$<?= number_format($p['precio'],2) ?></strong>
          <a class="btn btn-outline-light w-100 mt-3" href="producto.php?id=<?= $p['id_producto'] ?>">Ver producto</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
</div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
