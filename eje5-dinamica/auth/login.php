<?php
require __DIR__.'/../config/conexion.php';
require __DIR__.'/../config/session.php';
$pageTitle='Iniciar sesión'; $basePath='../'; $error='';
if (estaAutenticado()) { header('Location: ../index.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    validarCsrf();
    $correo=trim($_POST['correo']??'');
    $pass=$_POST['password']??'';
    $stmt=$pdo->prepare("SELECT id_usuario,nombre,apellidos,correo,password,rol,estado FROM usuario WHERE correo=? LIMIT 1");
    $stmt->execute([$correo]); $u=$stmt->fetch();
    if ($u && $u['estado'] && password_verify($pass,$u['password'])) {
        unset($u['password']);
        session_regenerate_id(true);
        $_SESSION['usuario']=$u;
        header('Location: ../index.php'); exit;
    }
    $error='Correo o contraseña incorrectos.';
}
include __DIR__.'/../partials/header.php';
?>
<main class="py-5"><div class="container" style="max-width:560px">
<h1>Iniciar sesión</h1><p class="text-secondary">Accede a tu cuenta de FigureVerse.</p>
<?php if(isset($_GET['msg'])): ?><div class="alert alert-info">Inicia sesión para continuar.</div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" class="card p-4">
<input type="hidden" name="csrf" value="<?= csrfToken() ?>">
<label class="form-label">Correo</label><input class="form-control" type="email" name="correo" required autocomplete="email">
<label class="form-label mt-3">Contraseña</label><input class="form-control" type="password" name="password" required minlength="6" autocomplete="current-password">
<button class="btn btn-primary mt-4">Entrar</button>
<a class="btn btn-outline-light mt-2" href="registro.php">Crear una cuenta</a>
</form></div></main>
<?php include __DIR__.'/../partials/footer.php'; ?>
