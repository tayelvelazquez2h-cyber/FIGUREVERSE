<?php
require __DIR__.'/../config/conexion.php';require __DIR__.'/../config/session.php';exigirLogin('../');$u=usuarioActual();$id=(int)($_GET['id']??0);$pageTitle='Pedido';$basePath='../';
$sql="SELECT p.*,d.calle,d.numero,d.colonia,d.ciudad,d.estado AS edo,d.codigo_postal,pa.metodo_pago,pa.estado_pago,pa.referencia,e.empresa_envio,e.numero_guia,e.fecha_entrega_estimada,e.fecha_entrega,e.estado_envio FROM pedido p JOIN direccion d ON d.id_direccion=p.id_direccion LEFT JOIN pago pa ON pa.id_pedido=p.id_pedido LEFT JOIN envio e ON e.id_pedido=p.id_pedido WHERE p.id_pedido=? AND p.id_usuario=?";
$s=$pdo->prepare($sql);$s->execute([$id,$u['id_usuario']]);$p=$s->fetch();if(!$p)exit('Pedido no encontrado');
$s=$pdo->prepare("SELECT dp.*,pr.nombre FROM detalle_pedido dp JOIN producto pr ON pr.id_producto=dp.id_producto WHERE dp.id_pedido=?");$s->execute([$id]);$det=$s->fetchAll();
include __DIR__.'/../partials/header.php';
?>
<main class="py-5"><div class="container"><h1>Pedido #<?= $p['id_pedido'] ?></h1><div class="mb-3"><a class="btn btn-primary" href="ticket.php?id=<?= $p['id_pedido'] ?>">Generar ticket</a></div><?php if(isset($_GET['nuevo'])):?><div class="alert alert-success">Pedido creado correctamente.</div><?php endif; ?>
<div class="row g-4"><div class="col-lg-8"><div class="card p-4"><h3>Productos</h3><?php foreach($det as $d): ?><div class="d-flex justify-content-between border-bottom py-2"><span><?= htmlspecialchars($d['nombre']) ?> × <?= $d['cantidad'] ?></span><strong>$<?= number_format($d['subtotal'],2) ?></strong></div><?php endforeach; ?><div class="d-flex justify-content-between pt-3"><h4>Total</h4><h4>$<?= number_format($p['total'],2) ?></h4></div></div></div>
<div class="col-lg-4"><div class="card p-4 mb-3"><h4>Envío</h4><p><?= htmlspecialchars($p['calle'].' '.$p['numero'].', '.$p['colonia'].', '.$p['ciudad'].', '.$p['edo'].' '.$p['codigo_postal']) ?></p><p>Estado: <?= htmlspecialchars($p['estado_envio']??'Pendiente') ?><br>Entrega estimada: <?= htmlspecialchars($p['fecha_entrega_estimada']??'Por definir') ?></p></div><div class="card p-4"><h4>Pago</h4><p><?= htmlspecialchars($p['metodo_pago']??'') ?><br><?= htmlspecialchars($p['estado_pago']??'') ?><br>Ref: <?= htmlspecialchars($p['referencia']??'') ?></p></div></div></div>
</div></main>
<?php include __DIR__.'/../partials/footer.php'; ?>
