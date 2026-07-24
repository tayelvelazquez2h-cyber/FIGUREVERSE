<?php
require __DIR__.'/../config/conexion.php'; require __DIR__.'/../config/session.php'; exigirAdmin('../');
$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare("SELECT imagen FROM producto WHERE id_producto=?");
$stmt->execute([$id]); $p=$stmt->fetch();
if($p){
    $stmt=$pdo->prepare("DELETE FROM producto WHERE id_producto=?");
    $stmt->execute([$id]);
    if(!empty($p['imagen'])){
        $file=__DIR__.'/../'.$p['imagen'];
        if(is_file($file)) @unlink($file);
    }
}
header('Location: productos.php?ok=1');
