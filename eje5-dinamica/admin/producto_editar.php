<?php
require __DIR__.'/../config/conexion.php'; require __DIR__.'/../config/session.php'; exigirAdmin('../');
require __DIR__.'/_helpers.php';
$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare("SELECT p.*,i.stock,i.stock_minimo FROM producto p JOIN inventario i ON i.id_producto=p.id_producto WHERE p.id_producto=?");
$stmt->execute([$id]); $p=$stmt->fetch(); if(!$p) exit('Producto no encontrado');
$pageTitle='Editar producto'; $basePath='../'; $cats=cargarCatalogos($pdo); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
try{
    $imagen=guardarImagen($_FILES['imagen']??[],$p['imagen']);
    $pdo->beginTransaction();
    $stmt=$pdo->prepare("UPDATE producto SET nombre=?,personaje=?,descripcion=?,escala=?,precio=?,imagen=?,estado=?,destacado=?,fecha_lanzamiento=?,id_linea=?,id_franquicia=?,id_categoria=? WHERE id_producto=?");
    $stmt->execute([
      trim($_POST['nombre']),trim($_POST['personaje']??''),trim($_POST['descripcion']??''),trim($_POST['escala']??''),
      (float)$_POST['precio'],$imagen,$_POST['estado'],isset($_POST['destacado'])?1:0,$_POST['fecha_lanzamiento']?:null,
      (int)$_POST['id_linea'],(int)$_POST['id_franquicia'],(int)$_POST['id_categoria'],$id
    ]);
    $stmt=$pdo->prepare("UPDATE inventario SET stock=?,stock_minimo=? WHERE id_producto=?");
    $stmt->execute([(int)$_POST['stock'],(int)$_POST['stock_minimo'],$id]);
    $pdo->commit();
    header('Location: productos.php?ok=1'); exit;
}catch(Throwable $e){ if($pdo->inTransaction())$pdo->rollBack(); $error=$e->getMessage(); }
}
include __DIR__.'/../partials/header.php';
?>
<main class="py-5"><div class="container" style="max-width:900px">
<h1>Editar producto</h1>
<?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card p-4">
<div class="row g-3">
<div class="col-md-8"><label class="form-label">Nombre *</label><input class="form-control" name="nombre" value="<?= htmlspecialchars($p['nombre']) ?>" required></div>
<div class="col-md-4"><label class="form-label">Personaje</label><input class="form-control" name="personaje" value="<?= htmlspecialchars($p['personaje']??'') ?>"></div>
<div class="col-12"><label class="form-label">Descripción</label><textarea class="form-control" name="descripcion" rows="3"><?= htmlspecialchars($p['descripcion']??'') ?></textarea></div>
<div class="col-md-3"><label class="form-label">Escala</label><input class="form-control" name="escala" value="<?= htmlspecialchars($p['escala']??'') ?>"></div>
<div class="col-md-3"><label class="form-label">Precio *</label><input class="form-control" type="number" step="0.01" min="0" name="precio" value="<?= htmlspecialchars($p['precio']) ?>" required></div>
<div class="col-md-3"><label class="form-label">Stock *</label><input class="form-control" type="number" min="0" name="stock" value="<?= (int)$p['stock'] ?>" required></div>
<div class="col-md-3"><label class="form-label">Stock mínimo</label><input class="form-control" type="number" min="0" name="stock_minimo" value="<?= (int)$p['stock_minimo'] ?>"></div>
<div class="col-md-4"><label class="form-label">Línea</label><select class="form-select" name="id_linea"><?php foreach($cats['lineas'] as $x): ?><option value="<?= $x['id_linea'] ?>" <?= $x['id_linea']==$p['id_linea']?'selected':'' ?>><?= htmlspecialchars($x['marca'].' - '.$x['nombre']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Franquicia</label><select class="form-select" name="id_franquicia"><?php foreach($cats['franquicias'] as $x): ?><option value="<?= $x['id_franquicia'] ?>" <?= $x['id_franquicia']==$p['id_franquicia']?'selected':'' ?>><?= htmlspecialchars($x['nombre']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Categoría</label><select class="form-select" name="id_categoria"><?php foreach($cats['categorias'] as $x): ?><option value="<?= $x['id_categoria'] ?>" <?= $x['id_categoria']==$p['id_categoria']?'selected':'' ?>><?= htmlspecialchars($x['nombre']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Estado</label><select class="form-select" name="estado"><?php foreach(['Disponible','Agotado','Preventa','Proximamente'] as $e): ?><option <?= $e===$p['estado']?'selected':'' ?>><?= $e ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Fecha lanzamiento</label><input class="form-control" type="date" name="fecha_lanzamiento" value="<?= htmlspecialchars($p['fecha_lanzamiento']??'') ?>"></div>
<div class="col-md-4 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="destacado" id="destacado" <?= $p['destacado']?'checked':'' ?>><label class="form-check-label" for="destacado">Producto destacado</label></div></div>
<div class="col-12"><label class="form-label">Cambiar imagen</label><input class="form-control" type="file" name="imagen" id="imagen" accept=".jpg,.jpeg,.png,.webp">
<?php if($p['imagen']): ?><img id="preview" class="preview-img mt-3" src="../<?= htmlspecialchars($p['imagen']) ?>" alt="Imagen actual"><?php else: ?><img id="preview" class="preview-img d-none mt-3" alt="Vista previa"><?php endif; ?></div>
</div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Actualizar producto</button><a class="btn btn-outline-light" href="productos.php">Cancelar</a></div>
</form></div></main>
<?php include __DIR__.'/../partials/footer.php'; ?>
