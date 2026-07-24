<?php
require __DIR__.'/../config/conexion.php'; require __DIR__.'/_cart.php';
$pageTitle='Carrito';$basePath='../';$c=carritoSesion();$items=[];$total=0;
if($c){
 $ids=array_map('intval',array_keys($c));$marks=implode(',',array_fill(0,count($ids),'?'));
 $s=$pdo->prepare("SELECT p.id_producto,p.nombre,p.precio,p.imagen,i.stock FROM producto p JOIN inventario i ON i.id_producto=p.id_producto WHERE p.id_producto IN ($marks)");
 $s->execute($ids);
 foreach($s->fetchAll() as $p){$p['cantidad']=(int)$c[$p['id_producto']];$p['subtotal']=$p['cantidad']*$p['precio'];$total+=$p['subtotal'];$items[]=$p;}
}
include __DIR__.'/../partials/header.php';
?>
<main class="py-5"><div class="container"><h1>Carrito</h1>
<?php if(!$items): ?><div class="alert alert-secondary">Tu carrito está vacío.</div><?php endif; ?>
<?php foreach($items as $p): ?><div class="card p-3 mb-3"><div class="row align-items-center g-3">
<div class="col-md-5"><strong><?= htmlspecialchars($p['nombre']) ?></strong><div class="text-secondary">$<?= number_format($p['precio'],2) ?> c/u</div></div>
<div class="col-md-4"><form class="d-flex gap-2" method="post" action="actualizar.php"><input type="hidden" name="id_producto" value="<?= $p['id_producto'] ?>"><input class="form-control" type="number" min="1" max="<?= $p['stock'] ?>" name="cantidad" value="<?= $p['cantidad'] ?>"><button class="btn btn-outline-light">Actualizar</button></form></div>
<div class="col-md-2"><strong>$<?= number_format($p['subtotal'],2) ?></strong></div>
<div class="col-md-1"><a class="btn btn-danger btn-sm" href="eliminar.php?id=<?= $p['id_producto'] ?>">X</a></div>
</div></div><?php endforeach; ?>
<div class="card p-4"><div class="d-flex justify-content-between"><h3>Total</h3><h3>$<?= number_format($total,2) ?></h3></div>
<?php if($items): ?><a class="btn btn-primary mt-3" href="checkout.php">Continuar compra</a><?php endif; ?></div>
</div></main>
<?php include __DIR__.'/../partials/footer.php'; ?>
