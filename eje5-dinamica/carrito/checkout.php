<?php
require __DIR__.'/../config/conexion.php';require __DIR__.'/../config/session.php';require __DIR__.'/_cart.php';
exigirLogin('../');$u=usuarioActual();$c=carritoSesion();if(!$c){header('Location:index.php');exit;}
$pageTitle='Confirmar pedido';$basePath='../';$error='';
$stmt=$pdo->prepare("SELECT * FROM direccion WHERE id_usuario=? ORDER BY id_direccion DESC");$stmt->execute([$u['id_usuario']]);$dirs=$stmt->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 validarCsrf();
 try{
  $idDir=(int)($_POST['id_direccion']??0);$metodo=trim($_POST['metodo_pago']??'Tarjeta');
  if(!$idDir)throw new RuntimeException('Selecciona una dirección.');
  $ids=array_map('intval',array_keys($c));$marks=implode(',',array_fill(0,count($ids),'?'));
  $s=$pdo->prepare("SELECT p.id_producto,p.precio,i.stock FROM producto p JOIN inventario i ON i.id_producto=p.id_producto WHERE p.id_producto IN ($marks) FOR UPDATE");
  $pdo->beginTransaction();$s->execute($ids);$rows=$s->fetchAll();$total=0;
  foreach($rows as $p){$q=(int)$c[$p['id_producto']];if($q>$p['stock'])throw new RuntimeException('Stock insuficiente.');$total+=$q*$p['precio'];}
  $st=$pdo->prepare("INSERT INTO pedido(id_usuario,id_direccion,total,estado) VALUES(?,?,?,'Pagado')");$st->execute([$u['id_usuario'],$idDir,$total]);$idPedido=(int)$pdo->lastInsertId();
  foreach($rows as $p){$q=(int)$c[$p['id_producto']];$sub=$q*$p['precio'];$pdo->prepare("INSERT INTO detalle_pedido(id_pedido,id_producto,cantidad,precio_unitario,subtotal) VALUES(?,?,?,?,?)")->execute([$idPedido,$p['id_producto'],$q,$p['precio'],$sub]);$pdo->prepare("UPDATE inventario SET stock=stock-? WHERE id_producto=?")->execute([$q,$p['id_producto']]);}
  $pdo->prepare("INSERT INTO pago(id_pedido,metodo_pago,monto,fecha_pago,estado_pago,referencia) VALUES(?,?,?,NOW(),'Aprobado',?)")->execute([$idPedido,$metodo,$total,'SIM-'.str_pad((string)$idPedido,6,'0',STR_PAD_LEFT)]);
  $pdo->prepare("INSERT INTO envio(id_pedido,estado_envio,fecha_entrega_estimada) VALUES(?,'Pendiente',DATE_ADD(CURDATE(),INTERVAL 7 DAY))")->execute([$idPedido]);
  $pdo->commit();guardarCarrito([]);header('Location: ../pedidos/ver.php?id='.$idPedido.'&nuevo=1');exit;
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error=$e->getMessage();}
}
include __DIR__.'/../partials/header.php';
?>
<main class="py-5"><div class="container" style="max-width:800px"><h1>Confirmar pedido</h1>
<?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if(!$dirs): ?><div class="alert alert-warning">Primero agrega una dirección en <a href="../cuenta/index.php">Mi cuenta</a>.</div><?php else: ?>
<form method="post" class="card p-4"><input type="hidden" name="csrf" value="<?= csrfToken() ?>">
<label class="form-label">Dirección de envío</label><select class="form-select" name="id_direccion" required><?php foreach($dirs as $d): ?><option value="<?= $d['id_direccion'] ?>"><?= htmlspecialchars($d['calle'].' '.$d['numero'].', '.$d['ciudad']) ?></option><?php endforeach; ?></select>
<label class="form-label mt-3">Método de pago (simulado)</label><select class="form-select" name="metodo_pago"><option>Tarjeta</option><option>Transferencia</option><option>Pago en tienda</option></select>
<div class="alert alert-info mt-3">Para fines académicos, el pago se registra como aprobado de forma simulada.</div>
<button class="btn btn-primary">Crear pedido</button></form><?php endif; ?>
</div></main>
<?php include __DIR__.'/../partials/footer.php'; ?>
