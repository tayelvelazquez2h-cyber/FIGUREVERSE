<?php
require __DIR__.'/../config/conexion.php'; require __DIR__.'/../config/session.php';
exigirLogin('../'); $pageTitle='Mi cuenta'; $basePath='../'; $u=usuarioActual(); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  validarCsrf();
  if(($_POST['accion']??'')==='direccion'){
    $stmt=$pdo->prepare("INSERT INTO direccion(id_usuario,calle,numero,colonia,ciudad,estado,codigo_postal,referencias) VALUES(?,?,?,?,?,?,?,?)");
    $stmt->execute([$u['id_usuario'],trim($_POST['calle']),trim($_POST['numero']),trim($_POST['colonia']),trim($_POST['ciudad']),trim($_POST['estado']),trim($_POST['codigo_postal']),trim($_POST['referencias']??'')?:null]);
    $msg='Dirección agregada.';
  }
}
$stmt=$pdo->prepare("SELECT * FROM direccion WHERE id_usuario=? ORDER BY id_direccion DESC");$stmt->execute([$u['id_usuario']]);$dirs=$stmt->fetchAll();
include __DIR__.'/../partials/header.php';
?>
<main class="py-5"><div class="container"><h1>Mi cuenta</h1>
<div class="row g-4">
<div class="col-lg-5"><div class="card p-4"><h3><?= htmlspecialchars($u['nombre'].' '.$u['apellidos']) ?></h3><p class="text-secondary"><?= htmlspecialchars($u['correo']) ?><br>Rol: <?= htmlspecialchars($u['rol']) ?></p></div></div>
<div class="col-lg-7">
<?php if($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<div class="card p-4 mb-4"><h3>Agregar dirección</h3><form method="post">
<input type="hidden" name="csrf" value="<?= csrfToken() ?>"><input type="hidden" name="accion" value="direccion">
<div class="row g-3">
<div class="col-md-8"><input class="form-control" name="calle" placeholder="Calle" required></div><div class="col-md-4"><input class="form-control" name="numero" placeholder="Número" required></div>
<div class="col-md-6"><input class="form-control" name="colonia" placeholder="Colonia" required></div><div class="col-md-6"><input class="form-control" name="ciudad" placeholder="Ciudad" required></div>
<div class="col-md-8"><input class="form-control" name="estado" placeholder="Estado" required></div><div class="col-md-4"><input class="form-control" name="codigo_postal" placeholder="C.P." required></div>
<div class="col-12"><textarea class="form-control" name="referencias" placeholder="Referencias"></textarea></div>
</div><button class="btn btn-primary mt-3">Guardar dirección</button></form></div>
<h3>Mis direcciones</h3>
<?php if(!$dirs): ?><p class="text-secondary">Aún no tienes direcciones registradas.</p><?php endif; ?>
<?php foreach($dirs as $d): ?><div class="card p-3 mb-2"><?= htmlspecialchars($d['calle'].' '.$d['numero'].', '.$d['colonia'].', '.$d['ciudad'].', '.$d['estado'].' C.P. '.$d['codigo_postal']) ?></div><?php endforeach; ?>
</div></div></div></main>
<?php include __DIR__.'/../partials/footer.php'; ?>
