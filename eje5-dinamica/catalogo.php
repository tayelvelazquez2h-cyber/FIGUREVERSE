<?php
require __DIR__ . '/config/conexion.php';
$pageTitle='Catálogo'; $basePath='';
$q = trim($_GET['q'] ?? '');
$sql = "
SELECT p.*, i.stock, l.nombre AS linea, m.nombre AS marca, f.nombre AS franquicia, c.nombre AS categoria
FROM producto p
JOIN inventario i ON i.id_producto=p.id_producto
JOIN linea l ON l.id_linea=p.id_linea
JOIN marca m ON m.id_marca=l.id_marca
JOIN franquicia f ON f.id_franquicia=p.id_franquicia
JOIN categoria c ON c.id_categoria=p.id_categoria
";
$params=[];
if($q!==''){ $sql.=" WHERE p.nombre LIKE :q OR p.personaje LIKE :q OR f.nombre LIKE :q"; $params['q']="%$q%"; }
$sql.=" ORDER BY p.id_producto DESC";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $productos=$stmt->fetchAll();
include __DIR__.'/partials/header.php';
?>
<main class="py-5"><div class="container">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h1>Catálogo</h1><p class="text-secondary">Productos cargados directamente desde MySQL.</p></div>
<form class="d-flex gap-2" method="get"><input class="form-control" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Buscar producto..."><button class="btn btn-primary">Buscar</button></form></div>
<div class="row g-4">
<?php foreach($productos as $p): ?>
<div class="col-md-6 col-lg-4">
<div class="card h-100">
<div class="product-img">
<?php if(!empty($p['imagen']) && file_exists(__DIR__.'/'.$p['imagen'])): ?><img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
<?php else: ?><span class="placeholder-img">📦</span><?php endif; ?>
</div>
<div class="card-body">
<span class="badge-state"><?= htmlspecialchars($p['estado']) ?></span>
<h4 class="mt-2"><?= htmlspecialchars($p['nombre']) ?></h4>
<p class="text-secondary"><?= htmlspecialchars($p['marca']) ?> · <?= htmlspecialchars($p['linea']) ?><br><?= htmlspecialchars($p['franquicia']) ?> · <?= htmlspecialchars($p['categoria']) ?></p>
<p><strong>$<?= number_format($p['precio'],2) ?></strong> · Stock: <?= (int)$p['stock'] ?></p>
<a class="btn btn-primary" href="producto.php?id=<?= $p['id_producto'] ?>">Ver detalle</a>
</div></div></div>
<?php endforeach; ?>
</div></div></main>
<?php include __DIR__.'/partials/footer.php'; ?>
