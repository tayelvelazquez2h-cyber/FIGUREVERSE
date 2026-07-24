<?php
require __DIR__.'/../config/conexion.php';
require __DIR__.'/../config/session.php';
exigirLogin('../');

$u = usuarioActual();
$id = (int)($_GET['id'] ?? 0);

$sql = "
SELECT
  p.id_pedido, p.fecha_pedido, p.total, p.estado,
  d.calle, d.numero, d.colonia, d.ciudad, d.estado AS estado_direccion, d.codigo_postal,
  pa.metodo_pago, pa.estado_pago, pa.referencia,
  e.estado_envio, e.fecha_entrega_estimada
FROM pedido p
JOIN direccion d ON d.id_direccion = p.id_direccion
LEFT JOIN pago pa ON pa.id_pedido = p.id_pedido
LEFT JOIN envio e ON e.id_pedido = p.id_pedido
WHERE p.id_pedido = ? AND p.id_usuario = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id, $u['id_usuario']]);
$pedido = $stmt->fetch();

if (!$pedido) {
    http_response_code(404);
    exit('Ticket no encontrado.');
}

$stmt = $pdo->prepare("
SELECT dp.cantidad, dp.precio_unitario, dp.subtotal, pr.nombre
FROM detalle_pedido dp
JOIN producto pr ON pr.id_producto = dp.id_producto
WHERE dp.id_pedido = ?
");
$stmt->execute([$id]);
$detalles = $stmt->fetchAll();

$folio = 'FV-' . str_pad((string)$pedido['id_pedido'], 6, '0', STR_PAD_LEFT);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ticket <?= htmlspecialchars($folio) ?> | FigureVerse</title>
<style>
body{font-family:Arial,sans-serif;background:#ececec;margin:0;padding:24px;color:#111}
.ticket{max-width:760px;margin:auto;background:white;padding:28px;border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,.12)}
.head{display:flex;justify-content:space-between;gap:20px;align-items:flex-start;border-bottom:2px dashed #bbb;padding-bottom:18px}
.brand{font-size:28px;font-weight:800}.brand span{color:#7c3aed}
.small{color:#666;font-size:14px}.row{display:flex;justify-content:space-between;gap:20px;margin:8px 0}
table{width:100%;border-collapse:collapse;margin-top:18px}
th,td{padding:10px;border-bottom:1px solid #ddd;text-align:left}
th:last-child,td:last-child{text-align:right}
.total{font-size:22px;font-weight:800;margin-top:18px}
.note{margin-top:22px;padding-top:16px;border-top:2px dashed #bbb;color:#555;font-size:13px}
.actions{max-width:760px;margin:16px auto;display:flex;gap:10px;justify-content:center}
button,a{padding:10px 16px;border-radius:8px;border:0;text-decoration:none;cursor:pointer}
button{background:#7c3aed;color:#fff}a{background:#222;color:#fff}
@media print{
  body{background:white;padding:0}
  .ticket{box-shadow:none;border-radius:0;max-width:none}
  .actions{display:none}
}
</style>
</head>
<body>
<div class="ticket">
  <div class="head">
    <div>
      <div class="brand">FIGURE<span>VERSE</span></div>
      <div class="small">Comprobante académico de compra</div>
    </div>
    <div class="small">
      <strong>Folio:</strong> <?= htmlspecialchars($folio) ?><br>
      <strong>Fecha:</strong> <?= htmlspecialchars($pedido['fecha_pedido']) ?>
    </div>
  </div>

  <h3>Cliente</h3>
  <div class="row"><span>Nombre</span><strong><?= htmlspecialchars($u['nombre'].' '.$u['apellidos']) ?></strong></div>
  <div class="row"><span>Correo</span><strong><?= htmlspecialchars($u['correo']) ?></strong></div>

  <h3>Productos</h3>
  <table>
    <thead><tr><th>Producto</th><th>Cant.</th><th>Precio</th><th>Subtotal</th></tr></thead>
    <tbody>
      <?php foreach($detalles as $d): ?>
      <tr>
        <td><?= htmlspecialchars($d['nombre']) ?></td>
        <td><?= (int)$d['cantidad'] ?></td>
        <td>$<?= number_format($d['precio_unitario'],2) ?></td>
        <td>$<?= number_format($d['subtotal'],2) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="row total"><span>Total</span><span>$<?= number_format($pedido['total'],2) ?></span></div>

  <h3>Pago</h3>
  <div class="row"><span>Método</span><strong><?= htmlspecialchars($pedido['metodo_pago'] ?? 'No especificado') ?></strong></div>
  <div class="row"><span>Estado</span><strong><?= htmlspecialchars($pedido['estado_pago'] ?? 'Pendiente') ?></strong></div>
  <div class="row"><span>Referencia</span><strong><?= htmlspecialchars($pedido['referencia'] ?? '—') ?></strong></div>

  <h3>Envío</h3>
  <div class="small">
    <?= htmlspecialchars($pedido['calle'].' '.$pedido['numero'].', '.$pedido['colonia'].', '.$pedido['ciudad'].', '.$pedido['estado_direccion'].' C.P. '.$pedido['codigo_postal']) ?>
  </div>
  <div class="row"><span>Estado</span><strong><?= htmlspecialchars($pedido['estado_envio'] ?? 'Pendiente') ?></strong></div>
  <div class="row"><span>Entrega estimada</span><strong><?= htmlspecialchars($pedido['fecha_entrega_estimada'] ?? 'Por definir') ?></strong></div>

  <div class="note">
    Este ticket es una simulación académica generada por FigureVerse. No representa una transacción bancaria real ni tiene validez fiscal.
  </div>
</div>
<div class="actions">
  <button onclick="window.print()">Imprimir / Guardar como PDF</button>
  <a href="ver.php?id=<?= $pedido['id_pedido'] ?>">Volver al pedido</a>
</div>
</body>
</html>
