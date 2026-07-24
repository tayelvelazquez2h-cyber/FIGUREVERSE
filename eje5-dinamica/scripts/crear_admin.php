<?php
require __DIR__.'/../config/conexion.php';
$correo='admin@figureverse.local';
$pass='Admin123!';
$hash=password_hash($pass,PASSWORD_DEFAULT);
$stmt=$pdo->prepare("SELECT id_usuario FROM usuario WHERE correo=?");$stmt->execute([$correo]);
if($stmt->fetchColumn()){
  $pdo->prepare("UPDATE usuario SET password=?,rol='administrador',estado=1 WHERE correo=?")->execute([$hash,$correo]);
  echo "Administrador actualizado.<br>";
}else{
  $pdo->prepare("INSERT INTO usuario(nombre,apellidos,correo,password,rol,estado) VALUES('Administrador','FigureVerse',?,?,'administrador',1)")->execute([$correo,$hash]);
  echo "Administrador creado.<br>";
}
echo "Correo: $correo<br>Contraseña temporal: $pass<br><strong>Elimina este archivo después de ejecutarlo.</strong>";
