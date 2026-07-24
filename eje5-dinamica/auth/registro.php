<?php
require __DIR__.'/../config/conexion.php';
require __DIR__.'/../config/session.php';
$pageTitle='Registro'; $basePath='../'; $error='';
if (estaAutenticado()) { header('Location: ../index.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    validarCsrf();
    $nombre=trim($_POST['nombre']??''); $apellidos=trim($_POST['apellidos']??'');
    $correo=trim($_POST['correo']??''); $telefono=trim($_POST['telefono']??'');
    $pass=$_POST['password']??''; $confirm=$_POST['confirmar']??'';
    try {
        if($nombre===''||$apellidos===''||!filter_var($correo,FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Revisa los datos.');
        if(strlen($pass)<6) throw new RuntimeException('La contraseña debe tener al menos 6 caracteres.');
        if($pass!==$confirm) throw new RuntimeException('Las contraseñas no coinciden.');
        $hash=password_hash($pass,PASSWORD_DEFAULT);
        $stmt=$pdo->prepare("INSERT INTO usuario(nombre,apellidos,correo,password,telefono,rol) VALUES(?,?,?,?,?,'cliente')");
        $stmt->execute([$nombre,$apellidos,$correo,$hash,$telefono?:null]);
        header('Location: login.php?registro=1'); exit;
    } catch(Throwable $e) {
        $error = str_contains($e->getMessage(),'Duplicate') ? 'Ese correo ya está registrado.' : $e->getMessage();
    }
}
include __DIR__.'/../partials/header.php';
?>
<main class="py-5"><div class="container" style="max-width:700px"><h1>Crear cuenta</h1>
<?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" class="card p-4">
<input type="hidden" name="csrf" value="<?= csrfToken() ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Nombre</label><input class="form-control" name="nombre" required></div>
<div class="col-md-6"><label class="form-label">Apellidos</label><input class="form-control" name="apellidos" required></div>
<div class="col-md-8"><label class="form-label">Correo</label><input class="form-control" type="email" name="correo" required></div>
<div class="col-md-4"><label class="form-label">Teléfono</label><input class="form-control" name="telefono"></div>
<div class="col-md-6"><label class="form-label">Contraseña</label><input class="form-control" type="password" name="password" minlength="6" required></div>
<div class="col-md-6"><label class="form-label">Confirmar</label><input class="form-control" type="password" name="confirmar" minlength="6" required></div>
</div><button class="btn btn-primary mt-4">Registrarme</button></form></div></main>
<?php include __DIR__.'/../partials/footer.php'; ?>
