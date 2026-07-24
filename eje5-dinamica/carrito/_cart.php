<?php
require_once __DIR__.'/../config/session.php';
function carritoSesion(): array { return $_SESSION['carrito'] ?? []; }
function guardarCarrito(array $c): void { $_SESSION['carrito']=$c; }
