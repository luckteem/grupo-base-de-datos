<?php
$raiz = "";
include $raiz . "logica/requiere_sesion.php";
$tituloPagina = "Mis compras - TODOMODA";

// comprar.php deja guardado el número de la compra nueva; se muestra una sola vez
$compraDestacada = $_SESSION["compra_nueva"] ?? 0;
unset($_SESSION["compra_nueva"]);

include $raiz . "logica/header.php";

// El cliente ve solo sus compras; el administrador ve todas
$filtro = "";
if (!$esAdmin) {
    $filtro = "WHERE compras.id_cliente = $idCliente";
}

// La base junta los productos de cada compra, suma el total y arma el resumen
$resultadoCompras = mysqli_query($con, "SELECT compras.id_compra, compras.id_cliente,
    MIN(compras.fecha_compra) AS fecha_compra,
    MIN(COALESCE(usuarios.nombre, CONCAT('Cliente #', compras.id_cliente))) AS nombre_cliente,
    SUM(compras.subtotal) AS total,
    GROUP_CONCAT(CONCAT(compras.nombre_producto, ' (', compras.marca_detalle, ') a \$', compras.subtotal) SEPARATOR ', ') AS resumen
    FROM compras
    LEFT JOIN usuarios ON compras.id_cliente = usuarios.id
    $filtro
    GROUP BY compras.id_compra, compras.id_cliente
    ORDER BY compras.id_compra DESC");
?>
<div class="container mt-4">
    <h2 class="titulo">Resumen de compras realizadas</h2>
    <div class="mb-3">
        <a href="catalogo_general.php" class="btn btn-todomoda btn-sm">Volver al catálogo</a>
        <a href="carrito.php" class="btn btn-primary btn-sm">Ir al carrito</a>
    </div>

    <?php if ($compraDestacada > 0): ?>
        <div class="alert alert-success">Compra #<?= $compraDestacada ?> confirmada y guardada con todos sus productos.</div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($resultadoCompras) === 0): ?>
        <div class="alert alert-light border">Todavía no hay compras registradas.</div>
    <?php endif; ?>

    <?php while ($compra = mysqli_fetch_assoc($resultadoCompras)):
        $idCompra = (int)$compra["id_compra"];
        $resultadoProductos = mysqli_query($con, "SELECT * FROM compras WHERE id_compra = $idCompra ORDER BY id_producto");
    ?>
        <div class="card mb-3 card-todomoda">
            <div class="card-header fw-bold">
                Compra #<?= $idCompra ?> — Cliente ID #<?= $compra["id_cliente"] ?> (<?= htmlspecialchars($compra["nombre_cliente"]) ?>) — <?= htmlspecialchars($compra["fecha_compra"]) ?>
            </div>
            <div class="card-body bg-white">
                <p class="mb-1"><strong>Compra id<?= $idCompra ?> cliente <?= htmlspecialchars($compra["nombre_cliente"]) ?>, compró: <?= htmlspecialchars($compra["resumen"]) ?></strong></p>
                <p class="mb-3 text-success fw-bold">Total de la compra: $<?= number_format($compra["total"], 0, ",", ".") ?></p>

                <table class="table table-sm mb-0 text-center">
                    <tr>
                        <th>ID Compra</th><th>ID Cliente</th><th>ID Producto</th><th>Producto</th>
                        <th>Detalle / Marca</th><th>Precio unitario</th><th>Cantidad</th><th>Subtotal</th>
                    </tr>
                    <?php while ($producto = mysqli_fetch_assoc($resultadoProductos)): ?>
                        <tr>
                            <td><strong><?= $producto["id_compra"] ?></strong></td>
                            <td><?= $producto["id_cliente"] ?></td>
                            <td><?= $producto["id_producto"] ?> (<code><?= htmlspecialchars($producto["tabla_producto"]) ?></code>)</td>
                            <td><?= htmlspecialchars($producto["nombre_producto"]) ?></td>
                            <td><?= htmlspecialchars($producto["marca_detalle"]) ?></td>
                            <td>$<?= number_format($producto["precio_unitario"], 0, ",", ".") ?></td>
                            <td><?= $producto["cantidad"] ?></td>
                            <td>$<?= number_format($producto["subtotal"], 0, ",", ".") ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>
    <?php endwhile; ?>
</div>
<?php include $raiz . "logica/footer.php"; ?>
