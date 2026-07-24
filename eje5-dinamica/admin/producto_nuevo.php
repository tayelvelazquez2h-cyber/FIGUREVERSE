<?php
require __DIR__.'/../config/conexion.php'; require __DIR__.'/../config/session.php'; exigirAdmin('../');
require __DIR__.'/_helpers.php';
$pageTitle='Agregar producto'; $basePath='../';
$cats=cargarCatalogos($pdo); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
try{
    $nombre=trim($_POST['nombre']??'');
    $precio=(float)($_POST['precio']??0);
    $stock=(int)($_POST['stock']??0);
    if($nombre===''||$precio<0||$stock<0) throw new RuntimeException('Revisa los datos obligatorios.');
    $imagen=guardarImagen($_FILES['imagen']??[]);
    $pdo->beginTransaction();
    $stmt=$pdo->prepare("INSERT INTO producto(nombre,personaje,descripcion,escala,precio,imagen,estado,destacado,fecha_lanzamiento,id_linea,id_franquicia,id_categoria)
    VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
      $nombre,trim($_POST['personaje']??''),trim($_POST['descripcion']??''),trim($_POST['escala']??''),
      $precio,$imagen,$_POST['estado']??'Disponible',isset($_POST['destacado'])?1:0,$_POST['fecha_lanzamiento']?:null,
      (int)$_POST['id_linea'],(int)$_POST['id_franquicia'],(int)$_POST['id_categoria']
    ]);
    $id=(int)$pdo->lastInsertId();
    $stmt=$pdo->prepare("INSERT INTO inventario(id_producto,stock,stock_minimo) VALUES(?,?,?)");
    $stmt->execute([$id,$stock,(int)($_POST['stock_minimo']??1)]);
    $pdo->commit();
    header('Location: productos.php?ok=1'); exit;
}catch(Throwable $e){ if($pdo->inTransaction())$pdo->rollBack(); $error=$e->getMessage(); }
}
include __DIR__.'/../partials/header.php';
?>
<main class="py-5"><div class="container" style="max-width:900px">
<h1>Agregar producto</h1>
<?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card p-4">
<div class="row g-3">
<div class="col-md-8"><label class="form-label">Nombre *</label><input class="form-control" name="nombre" required></div>
<div class="col-md-4"><label class="form-label">Personaje</label><input class="form-control" name="personaje"></div>
<div class="col-12"><label class="form-label">Descripción</label><textarea class="form-control" name="descripcion" rows="3"></textarea></div>
<div class="col-md-3"><label class="form-label">Escala</label><input class="form-control" name="escala" placeholder="1/12"></div>
<div class="col-md-3"><label class="form-label">Precio *</label><input class="form-control" type="number" step="0.01" min="0" name="precio" required></div>
<div class="col-md-3"><label class="form-label">Stock *</label><input class="form-control" type="number" min="0" name="stock" value="0" required></div>
<div class="col-md-3"><label class="form-label">Stock mínimo</label><input class="form-control" type="number" min="0" name="stock_minimo" value="1"></div>
<div class="col-md-4"><label class="form-label">Línea</label><select class="form-select" name="id_linea"><?php foreach($cats['lineas'] as $x): ?><option value="<?= $x['id_linea'] ?>"><?= htmlspecialchars($x['marca'].' - '.$x['nombre']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Franquicia</label><select class="form-select" name="id_franquicia"><?php foreach($cats['franquicias'] as $x): ?><option value="<?= $x['id_franquicia'] ?>"><?= htmlspecialchars($x['nombre']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Categoría</label><select class="form-select" name="id_categoria"><?php foreach($cats['categorias'] as $x): ?><option value="<?= $x['id_categoria'] ?>"><?= htmlspecialchars($x['nombre']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Estado</label><select class="form-select" name="estado"><option>Disponible</option><option>Agotado</option><option>Preventa</option><option>Proximamente</option></select></div>
<div class="col-md-4"><label class="form-label">Fecha lanzamiento</label><input class="form-control" type="date" name="fecha_lanzamiento"></div>
<div class="col-md-4 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="destacado" id="destacado"><label class="form-check-label" for="destacado">Producto destacado</label></div></div>
<div class="col-12"><label class="form-label">Imagen (JPG, PNG o WEBP, máx. 3 MB)</label><input class="form-control" type="file" name="imagen" id="imagen" accept=".jpg,.jpeg,.png,.webp"><img id="preview" class="preview-img d-none mt-3" alt="Vista previa"></div>
</div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Guardar producto</button><a class="btn btn-outline-light" href="productos.php">Cancelar</a></div>
</form></div></main>
<?php include __DIR__.'/../partials/footer.php'; ?>
