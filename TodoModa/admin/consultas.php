<?php
require_once __DIR__ . '/auth.php';
exigir_admin();
require_once __DIR__ . '/../conexion.php';
mysqli_set_charset($con, "utf8mb4");

$tablas = [
    'accesorios' => "CONCAT_WS(' - ', tipo, color)",
    'seccion_infantil' => "CONCAT_WS(' - ', producto, personaje)",
    'carteras_mochilas' => "modelo",
    'biyuteria' => "CONCAT_WS(' - ', producto, material)",
    'accesorios_pelo' => "producto",
    'cinturones' => "CONCAT_WS(' - ', producto, talle, color)",
    'make_up' => "producto",
    'fragancia_kbeauty_selfcare' => "CONCAT_WS(' - ', categoria, producto)",
    'papeleria_libro_giftcard' => "CONCAT_WS(' - ', producto, uso_tipo)",
    'invierno_botellas_loncheras' => "CONCAT_WS(' - ', producto, temporada)",
    'peluches_tazas' => "CONCAT_WS(' - ', producto, personaje)"
];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$partes = [];
foreach ($tablas as $tabla=>$nombre) {
    $partes[] = "SELECT '$tabla' AS categoria, id, $nombre AS producto, precio, stock FROM `$tabla`";
}
$union = implode(" UNION ALL ", $partes);

$resumen = $con->query("SELECT COUNT(*) AS cantidad, COALESCE(SUM(stock),0) AS unidades, COALESCE(AVG(precio),0) AS promedio FROM ($union) AS todos")->fetch_assoc();
$caro = $con->query("SELECT * FROM ($union) AS todos ORDER BY precio DESC LIMIT 1")->fetch_assoc();
$stockBajo = $con->query("SELECT * FROM ($union) AS todos WHERE stock <= 5 ORDER BY stock ASC, producto");
$agotados = $con->query("SELECT * FROM ($union) AS todos WHERE stock = 0 ORDER BY producto");
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Consultas - TodoModa</title>
<style>
body{font-family:Arial,sans-serif;background:#fff7fa;color:#352630;margin:0}header{background:#b94f79;color:white;padding:18px 5%}header a{color:white;margin-right:18px;text-decoration:none}main{max-width:1100px;margin:25px auto;padding:0 15px}h1,h2{color:#9f4568}.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}.card{background:white;border:1px solid #f0d5e0;border-radius:12px;padding:18px;margin-bottom:20px}.number{font-size:28px;font-weight:bold;color:#b94f79}table{width:100%;border-collapse:collapse}th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}th{background:#f9e8ef}.table-wrap{overflow-x:auto}.note{background:#fff0c9;padding:14px;border-radius:8px}
</style></head><body>
<header><strong>TodoModa | Consultas</strong><p><a href="index.php">Administrar productos</a><a href="../index.html">Volver a la tienda</a><a href="logout.php">Cerrar sesión</a></p></header>
<main><h1>Consultas de la base de datos</h1>
<div class="cards">
<div class="card">Cantidad de productos<div class="number"><?=$resumen['cantidad']?></div></div>
<div class="card">Unidades en stock<div class="number"><?=$resumen['unidades']?></div></div>
<div class="card">Precio promedio<div class="number">$<?=number_format((float)$resumen['promedio'],0,',','.')?></div></div>
<div class="card">Producto más caro<div class="number"><?=e($caro['producto'] ?? 'Sin datos')?></div><?php if($caro): ?>$<?=number_format((float)$caro['precio'],0,',','.')?><?php endif; ?></div>
</div>
<section class="card"><h2>Productos con stock bajo (5 o menos)</h2><div class="table-wrap"><table><tr><th>Producto</th><th>Categoría</th><th>Stock</th></tr>
<?php while($p=$stockBajo->fetch_assoc()): ?><tr><td><?=e($p['producto'])?></td><td><?=e($p['categoria'])?></td><td><?=$p['stock']?></td></tr><?php endwhile; ?>
</table></div></section>
<section class="card"><h2>Productos sin stock</h2><div class="table-wrap"><table><tr><th>Producto</th><th>Categoría</th><th>Stock</th></tr>
<?php while($p=$agotados->fetch_assoc()): ?><tr><td><?=e($p['producto'])?></td><td><?=e($p['categoria'])?></td><td><?=$p['stock']?></td></tr><?php endwhile; ?>
</table></div></section>
<p class="note"><strong>Sobre el producto más vendido:</strong> tu base de datos actual no guarda las ventas realizadas. Por eso todavía no se puede calcular esa consulta. Primero habría que guardar cada compra en MySQL.</p>
</main></body></html>
