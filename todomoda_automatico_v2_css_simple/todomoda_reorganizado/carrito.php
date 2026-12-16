<?php
$raiz = "";
include $raiz . "logica/requiere_sesion.php";
$tituloPagina = "Carrito - TODOMODA";
include $raiz . "logica/header.php";

// La base calcula el subtotal de cada fila y el total, sin sumar en PHP
$resultadoCarrito = mysqli_query($con, "SELECT *, precio_unitario * cantidad AS subtotal FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente ORDER BY tabla_producto, id_producto");
$resultadoTotal = mysqli_query($con, "SELECT COALESCE(SUM(precio_unitario * cantidad), 0) AS total FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente");
$total = mysqli_fetch_assoc($resultadoTotal)["total"];
?>
<div class="container mt-4">
    <h2 class="titulo">Carrito #<?= $idCarritoActual ?> — Cliente ID #<?= $idCliente ?></h2>
    <div class="mb-3">
        <a href="catalogo_general.php" class="btn btn-todomoda btn-sm">Seguir viendo catálogo</a>
        <a href="mis_compras.php" class="btn btn-info btn-sm">Ver compras realizadas</a>
    </div>

    <?php if (mysqli_num_rows($resultadoCarrito) === 0): ?>
        <div class="alert alert-light border">El carrito #<?= $idCarritoActual ?> está vacío. Agregá productos desde cualquier categoría.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered bg-white text-center align-middle">
                <tr>
                    <th>ID</th><th>ID Cliente</th><th>ID Producto</th><th>Producto</th>
                    <th>Detalle / Marca</th><th>Precio unitario</th><th>Cantidad</th><th>Subtotal</th><th>Acciones</th>
                </tr>
                <?php while ($fila = mysqli_fetch_assoc($resultadoCarrito)): ?>
                <tr>
                    <td><strong><?= $fila["id"] ?></strong></td>
                    <td><?= $fila["id_cliente"] ?></td>
                    <td><?= $fila["id_producto"] ?> (<code><?= htmlspecialchars($fila["tabla_producto"]) ?></code>)</td>
                    <td><?= htmlspecialchars($fila["nombre_producto"]) ?></td>
                    <td><?= htmlspecialchars($fila["marca_detalle"]) ?></td>
                    <td>$<?= number_format($fila["precio_unitario"], 0, ",", ".") ?></td>
                    <td>
                        <form method="post" action="logica/carrito_accion.php" class="d-inline-flex gap-1 justify-content-center">
                            <input type="hidden" name="accion" value="actualizar_cantidad">
                            <input type="hidden" name="tabla" value="<?= htmlspecialchars($fila["tabla_producto"]) ?>">
                            <input type="hidden" name="id_producto" value="<?= $fila["id_producto"] ?>">
                            <input type="number" name="cantidad" value="<?= $fila["cantidad"] ?>" min="1" class="form-control form-control-sm" style="width:70px;">
                            <button class="btn btn-sm btn-primary">Actualizar</button>
                        </form>
                    </td>
                    <td>$<?= number_format($fila["subtotal"], 0, ",", ".") ?></td>
                    <td>
                        <form method="post" action="logica/carrito_accion.php">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="tabla" value="<?= htmlspecialchars($fila["tabla_producto"]) ?>">
                            <input type="hidden" name="id_producto" value="<?= $fila["id_producto"] ?>">
                            <button class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center bg-white p-3 border rounded">
            <h4 class="mb-0">Total de la compra: $<?= number_format($total, 0, ",", ".") ?></h4>
            <form method="post" action="logica/comprar.php">
                <input type="hidden" name="accion" value="confirmar_compra">
                <button class="btn btn-success btn-lg">Comprar</button>
            </form>
        </div>
    <?php endif; ?>
</div>
<?php include $raiz . "logica/footer.php"; ?>
