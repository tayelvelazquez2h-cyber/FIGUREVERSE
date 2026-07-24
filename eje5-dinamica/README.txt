FIGUREVERSE - EJE 5 WEB DINÁMICA COMPLETA

REQUISITOS
- XAMPP/WAMP con Apache, PHP 8.x y MySQL.
- PDO MySQL habilitado.

INSTALACIÓN
1. Copia la carpeta del proyecto dentro de C:\xampp\htdocs\FigureVerse_Eje5_Completo
2. Inicia Apache y MySQL.
3. Importa sql/figureverse.sql en phpMyAdmin.
4. Revisa config/conexion.php (por defecto root sin contraseña).
5. Abre:
   http://localhost/FigureVerse_Eje5_Completo/
6. Para crear el administrador de demostración, abre UNA VEZ:
   http://localhost/FigureVerse_Eje5_Completo/scripts/crear_admin.php
   Credenciales:
   admin@figureverse.local
   Admin123!
   Después elimina scripts/crear_admin.php.

FUNCIONES IMPLEMENTADAS
- Registro real de clientes en MySQL.
- Login real con password_hash/password_verify.
- Sesiones PHP.
- Logout.
- Roles cliente/administrador.
- Protección real del módulo administrador.
- Catálogo y detalle alimentados por MySQL.
- Carrito con sesión PHP.
- Agregar, actualizar cantidades y eliminar productos.
- Cuenta de usuario y registro de direcciones.
- Checkout académico/simulado que crea:
  pedido + detalle_pedido + pago + envio
- Descuento real de stock al generar pedido.
- Historial y detalle de pedidos del usuario.
- CRUD completo de Producto + Inventario.
- Subida, reemplazo y eliminación de imágenes.
- Marca, línea, franquicia, categoría, estado, destacado, fecha de lanzamiento.
- Diseño Bootstrap + CSS personalizado.

CRUD
CREATE: producto_nuevo.php
READ: productos.php, catalogo.php, producto.php
UPDATE: producto_editar.php
DELETE: producto_eliminar.php

NOTA DE ALCANCE
El método de pago está simulado para fines académicos: no procesa tarjetas ni dinero real.
El CRUD principal obligatorio se implementa sobre producto/inventario.
Las demás tablas del modelo relacional están implementadas y varias ya participan en registro, carrito, pedidos, pago y envío.

SEGURIDAD BÁSICA
- Contraseñas cifradas con password_hash.
- PDO con consultas preparadas.
- Validación de subida de imágenes.
- Control de rol en /admin.
- Token CSRF en formularios sensibles principales.


TICKET DE COMPRA
- Cada pedido puede generar un ticket académico desde pedidos/ver.php.
- El ticket muestra folio, cliente, productos, cantidades, total, método de pago, dirección y envío.
- Incluye botón para imprimir o guardar como PDF desde el navegador.
- Es una simulación académica y no tiene validez fiscal.
