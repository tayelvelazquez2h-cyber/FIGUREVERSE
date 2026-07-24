<?php
require __DIR__.'/../config/conexion.php'; require __DIR__.'/../config/session.php'; exigirAdmin('../');
$pageTitle='Administración de productos'; $basePath='../';
$productos=$pdo->query("
SELECT p.id_producto,p.nombre,p.precio,p.estado,p.destacado,p.imagen,
i.stock,l.nombre AS linea,m.nombre AS marca,f.nombre AS franquicia,c.nombre AS categoria
FROM producto p
JOIN inventario i ON i.id_producto=p.id_producto
JOIN linea l ON l.id_linea=p.id_linea
JOIN marca m ON m.id_marca=l.id_marca
JOIN franquicia f ON f.id_franquicia=p.id_franquicia
JOIN categoria c ON c.id_categoria=p.id_categoria
ORDER BY p.id_producto DESC
")->fetchAll();
include __DIR__.'/../partials/header.php';
?>
<main class="py-5"><div class="container">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
<div><span class="badge text-bg-dark">MODO ADMINISTRADOR</span><h1 class="mt-2">Productos e inventario</h1><p class="text-secondary">CRUD real conectado con MySQL.</p></div>
<a class="btn btn-primary" href="producto_nuevo.php">+ Agregar producto</a>
</div>
<?php if(isset($_GET['ok'])): ?><div class="alert alert-success">Operación realizada correctamente.</div><?php endif; ?>
<div class="table-responsive">
<table class="table table-dark table-hover align-middle">
<thead><tr><th>ID</th><th>Producto</th><th>Clasificación</th><th>Precio</th><th>Stock</th><th>Estado</th><th>Acciones</th></tr></thead>
<tbody>
<?php foreach($productos as $p): ?>
<tr>
<td><?= $p['id_producto'] ?></td>
<td><?= htmlspecialchars($p['nombre']) ?><br><small class="text-secondary"><?= htmlspecialchars($p['marca']) ?> · <?= htmlspecialchars($p['linea']) ?></small></td>
<td><?= htmlspecialchars($p['franquicia']) ?><br><small><?= htmlspecialchars($p['categoria']) ?></small></td>
<td>$<?= number_format($p['precio'],2) ?></td>
<td><?= (int)$p['stock'] ?></td>
<td><?= htmlspecialchars($p['estado']) ?></td>
<td class="admin-actions">
<a class="btn btn-sm btn-outline-light" href="producto_editar.php?id=<?= $p['id_producto'] ?>">Editar</a>
<a class="btn btn-sm btn-danger" href="producto_eliminar.php?id=<?= $p['id_producto'] ?>" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
</td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
</div></main>
<?php include __DIR__.'/../partials/footer.php'; ?>
