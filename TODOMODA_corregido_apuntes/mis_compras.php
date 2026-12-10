<?php
// GUÍA DE LECTURA: Consulta y muestra el historial de compras del usuario; el administrador puede revisar las compras generales.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tituloPagina = "Mis compras - TODOMODA";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "header.php";

// Obtiene un dato enviado como parámetro en la dirección URL.
$compraOk = (int)($_GET["compra"] ?? 0);
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$sql = "SELECT c.*, u.nombre AS nombre_cliente FROM compras c LEFT JOIN usuarios u ON c.id_cliente = u.id";
// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if (!$esAdmin) { $sql .= " WHERE c.id_cliente = $idCliente"; }
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$sql .= " ORDER BY c.id_compra DESC, c.id_producto ASC";

// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
$res = mysqli_query($con, $sql);
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$compras = [];
// Repite el bloque mientras la condición sea verdadera; aquí suele recorrer filas devueltas por MySQL.
while ($f = mysqli_fetch_assoc($res)) {
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $idC = (int)$f["id_compra"];
    // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
    if (!isset($compras[$idC])) {
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $compras[$idC] = ["id_compra" => $idC, "cliente" => $f["nombre_cliente"], "fecha" => $f["fecha_compra"], "total" => 0, "items" => []];
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $compras[$idC]["total"] += (int)$f["subtotal"];
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $compras[$idC]["items"][] = $f;
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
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
