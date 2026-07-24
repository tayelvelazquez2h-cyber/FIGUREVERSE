<?php
require __DIR__.'/../config/conexion.php';require __DIR__.'/../config/session.php';exigirLogin('../');$u=usuarioActual();$pageTitle='Mis pedidos';$basePath='../';
$s=$pdo->prepare("SELECT p.*,e.estado_envio FROM pedido p LEFT JOIN envio e ON e.id_pedido=p.id_pedido WHERE p.id_usuario=? ORDER BY p.id_pedido DESC");$s->execute([$u['id_usuario']]);$pedidos=$s->fetchAll();
include __DIR__.'/../partials/header.php';
?>
<main class="py-5"><div class="container"><h1>Mis pedidos</h1>
<div class="table-responsive"><table class="table table-dark table-hover"><thead><tr><th>ID</th><th>Fecha</th><th>Total</th><th>Pedido</th><th>Envío</th><th></th></tr></thead><tbody>
<?php foreach($pedidos as $p): ?><tr><td>#<?= $p['id_pedido'] ?></td><td><?= htmlspecialchars($p['fecha_pedido']) ?></td><td>$<?= number_format($p['total'],2) ?></td><td><?= htmlspecialchars($p['estado']) ?></td><td><?= htmlspecialchars($p['estado_envio']??'Pendiente') ?></td><td><a class="btn btn-sm btn-outline-light" href="ver.php?id=<?= $p['id_pedido'] ?>">Ver</a></td></tr><?php endforeach; ?>
</tbody></table></div></div></main>
<?php include __DIR__.'/../partials/footer.php'; ?>
