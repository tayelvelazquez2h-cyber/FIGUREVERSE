<?php
require __DIR__.'/../config/conexion.php'; require __DIR__.'/_cart.php';
$id=(int)($_POST['id_producto']??$_GET['id']??0); $qty=max(1,(int)($_POST['cantidad']??1));
$stmt=$pdo->prepare("SELECT i.stock FROM producto p JOIN inventario i ON i.id_producto=p.id_producto WHERE p.id_producto=?");
$stmt->execute([$id]);$p=$stmt->fetch();
if($p && $p['stock']>0){
 $c=carritoSesion();$actual=(int)($c[$id]??0);$c[$id]=min($actual+$qty,(int)$p['stock']);guardarCarrito($c);
}
header('Location: index.php');
