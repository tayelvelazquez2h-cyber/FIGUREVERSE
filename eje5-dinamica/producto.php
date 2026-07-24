<?php
require __DIR__ . '/config/conexion.php';
$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare("
SELECT p.*, i.stock, l.nombre AS linea, m.nombre AS marca, f.nombre AS franquicia, c.nombre AS categoria
FROM producto p
JOIN inventario i ON i.id_producto=p.id_producto
JOIN linea l ON l.id_linea=p.id_linea
JOIN marca m ON m.id_marca=l.id_marca
JOIN franquicia f ON f.id_franquicia=p.id_franquicia
JOIN categoria c ON c.id_categoria=p.id_categoria
WHERE p.id_producto=?
");
$stmt->execute([$id]); $p=$stmt->fetch();
if(!$p){http_response_code(404);exit('Producto no encontrado');}
$pageTitle=$p['nombre']; $basePath='';
include __DIR__.'/partials/header.php';
?>
<main class="py-5"><div class="container">
<a href="catalogo.php">← Volver al catálogo</a>
<div class="row g-5 mt-1">
<div class="col-lg-6">
<div class="product-img rounded" style="height:520px">
<?php if(!empty($p['imagen']) && file_exists(__DIR__.'/'.$p['imagen'])): ?><img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
<?php else: ?><span class="placeholder-img" style="font-size:8rem">📦</span><?php endif; ?>
</div></div>
<div class="col-lg-6">
<span class="badge-state"><?= htmlspecialchars($p['estado']) ?></span>
<h1 class="mt-3"><?= htmlspecialchars($p['nombre']) ?></h1>
<p class="text-secondary"><?= nl2br(htmlspecialchars($p['descripcion']??'')) ?></p>
<dl class="row">
<dt class="col-4">Marca</dt><dd class="col-8"><?= htmlspecialchars($p['marca']) ?></dd>
<dt class="col-4">Línea</dt><dd class="col-8"><?= htmlspecialchars($p['linea']) ?></dd>
<dt class="col-4">Franquicia</dt><dd class="col-8"><?= htmlspecialchars($p['franquicia']) ?></dd>
<dt class="col-4">Categoría</dt><dd class="col-8"><?= htmlspecialchars($p['categoria']) ?></dd>
<dt class="col-4">Escala</dt><dd class="col-8"><?= htmlspecialchars($p['escala']??'—') ?></dd>
<dt class="col-4">Stock</dt><dd class="col-8"><?= (int)$p['stock'] ?></dd>
</dl>
<div class="display-6 fw-bold">$<?= number_format($p['precio'],2) ?></div>
<?php if((int)$p['stock']>0): ?>
<form method="post" action="carrito/agregar.php" class="mt-4 d-flex gap-2 align-items-end">
<input type="hidden" name="id_producto" value="<?= $p['id_producto'] ?>">
<div><label class="form-label">Cantidad</label><input class="form-control" style="max-width:110px" type="number" name="cantidad" min="1" max="<?= (int)$p['stock'] ?>" value="1"></div>
<button class="btn btn-primary">Agregar al carrito</button>
</form>
<?php else: ?><div class="alert alert-secondary mt-4">Producto agotado.</div><?php endif; ?>

</div></div></div></main>
<?php include __DIR__.'/partials/footer.php'; ?>
