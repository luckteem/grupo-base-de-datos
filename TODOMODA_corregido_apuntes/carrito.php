<?php
// GUÍA DE LECTURA: Consulta y muestra los productos del carrito actual, calcula subtotales y total, y permite modificar cantidades o eliminar artículos.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tituloPagina = "Carrito - TODOMODA";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "header.php";

// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
$resCar = mysqli_query($con, "SELECT * FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente ORDER BY tabla_producto, id_producto");
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$filas = [];
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$total = 0;
// Repite el bloque mientras la condición sea verdadera; aquí suele recorrer filas devueltas por MySQL.
while ($r = mysqli_fetch_assoc($resCar)) {
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $r["subtotal"] = (int)$r["precio_unitario"] * (int)$r["cantidad"];
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $total += $r["subtotal"];
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $filas[] = $r;
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}
?>
<div class="container mt-4">
    <h2 class="titulo">Carrito #<?= $idCarritoActual ?> — Cliente #<?= $idCliente ?></h2>
    <div class="mb-3">
        <a href="catalogo_general.php" class="btn btn-todomoda btn-sm">Seguir viendo catálogo</a>
        <a href="mis_compras.php" class="btn btn-info btn-sm">Ver compras realizadas</a>
    </div>
    <?php if (count($filas) === 0): ?>
        <div class="alert alert-light border">El carrito está vacío.</div>
    <?php else: ?>
        <table class="table table-bordered bg-white text-center align-middle">
            <tr><th>ID</th><th>Producto</th><th>Detalle</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th>Eliminar</th></tr>
            <?php foreach ($filas as $f): ?>
            <tr>
                <td><?= (int)$f["id_producto"] ?></td>
                <td><?= htmlspecialchars($f["nombre_producto"]) ?></td>
                <td><?= htmlspecialchars($f["marca_detalle"]) ?></td>
                <td>$<?= (int)$f["precio_unitario"] ?></td>
                <td>
                    <form method="post" action="carrito_accion.php" class="d-inline-flex gap-1">
                        <input type="hidden" name="accion" value="actualizar_cantidad">
                        <input type="hidden" name="tabla_producto" value="<?= htmlspecialchars($f["tabla_producto"]) ?>">
                        <input type="hidden" name="id_producto" value="<?= (int)$f["id_producto"] ?>">
                        <input type="number" name="cantidad" value="<?= (int)$f["cantidad"] ?>" min="1" class="form-control form-control-sm" style="width:70px;">
                        <button class="btn btn-sm btn-primary">Actualizar</button>
                    </form>
                </td>
                <td>$<?= $f["subtotal"] ?></td>
                <td>
                    <form method="post" action="carrito_accion.php">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="tabla_producto" value="<?= htmlspecialchars($f["tabla_producto"]) ?>">
                        <input type="hidden" name="id_producto" value="<?= (int)$f["id_producto"] ?>">
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <div class="d-flex justify-content-between align-items-center bg-white p-3 border rounded">
            <h4 class="mb-0">Total: $<?= $total ?></h4>
            <form method="post" action="comprar.php">
                <input type="hidden" name="accion" value="confirmar_compra">
                <button class="btn btn-success btn-lg">Comprar</button>
            </form>
        </div>
    <?php endif; ?>
</div>
<?php include "footer.php"; ?>
