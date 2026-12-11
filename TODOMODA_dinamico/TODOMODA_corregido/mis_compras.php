<?php
include "requiere_sesion.php";
$tituloPagina = "Mis compras - TODOMODA";
include "header.php";

$compraOk = (int)($_GET["compra"] ?? 0);
$sql = "SELECT c.*, u.nombre AS nombre_cliente FROM compras c LEFT JOIN usuarios u ON c.id_cliente = u.id";
if (!$esAdmin) { $sql .= " WHERE c.id_cliente = $idCliente"; }
$sql .= " ORDER BY c.id_compra DESC, c.id_producto ASC";

$res = mysqli_query($con, $sql);
$compras = [];
while ($f = mysqli_fetch_assoc($res)) {
    $idC = (int)$f["id_compra"];
    if (!isset($compras[$idC])) {
        $compras[$idC] = ["id_compra" => $idC, "cliente" => $f["nombre_cliente"], "fecha" => $f["fecha_compra"], "total" => 0, "items" => []];
    }
    $compras[$idC]["total"] += (int)$f["subtotal"];
    $compras[$idC]["items"][] = $f;
}
?>
<div class="container mt-4">
    <h2 class="titulo">Compras realizadas</h2>
    <?php if ($compraOk > 0): ?><div class="alert alert-success">Compra #<?= $compraOk ?> confirmada y guardada.</div><?php endif; ?>
    <?php if (count($compras) === 0): ?>
        <div class="alert alert-light border">Todavía no hay compras registradas.</div>
    <?php else: ?>
        <?php foreach ($compras as $comp): ?>
            <div class="card mb-3 card-todomoda">
                <div class="card-header fw-bold">Compra #<?= $comp["id_compra"] ?> — <?= htmlspecialchars($comp["cliente"]) ?> — <?= htmlspecialchars($comp["fecha"]) ?></div>
                <div class="card-body bg-white">
                    <p class="text-success fw-bold">Total: $<?= $comp["total"] ?></p>
                    <table class="table table-sm text-center mb-0">
                        <tr><th>Producto</th><th>Detalle</th><th>Precio</th><th>Cant.</th><th>Subtotal</th></tr>
                        <?php foreach ($comp["items"] as $d): ?>
                            <tr>
                                <td><?= htmlspecialchars($d["nombre_producto"]) ?></td>
                                <td><?= htmlspecialchars($d["marca_detalle"]) ?></td>
                                <td>$<?= (int)$d["precio_unitario"] ?></td>
                                <td><?= (int)$d["cantidad"] ?></td>
                                <td>$<?= (int)$d["subtotal"] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include "footer.php"; ?>
