<?php
require __DIR__.'/../config/conexion.php'; require __DIR__.'/_cart.php';
$id=(int)($_POST['id_producto']??0);$qty=(int)($_POST['cantidad']??1);$c=carritoSesion();
if($qty<=0) unset($c[$id]); else {$s=$pdo->prepare("SELECT stock FROM inventario WHERE id_producto=?");$s->execute([$id]);$st=(int)($s->fetchColumn()?:0);$c[$id]=max(1,min($qty,$st));}
guardarCarrito($c);header('Location: index.php');
