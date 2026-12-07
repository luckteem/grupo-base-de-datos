<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "requiere_sesion.php";
// $tituloPagina: título de la pestaña
$tituloPagina = "Carrito - TODOMODA";
// include: trae el código de otro archivo
include "header.php";

// mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; ORDER BY ordena; $resCar: resultado que devolvió una consulta; $con: la conexión con la base de datos; $idCarritoActual: número del carrito en uso; $idCliente: id del cliente
$resCar = mysqli_query($con, "SELECT * FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente ORDER BY tabla_producto, id_producto");
// $filas: lista de filas
$filas = [];
// $total: suma a pagar
$total = 0;

// mysqli_fetch_assoc(): toma una fila, con los nombres de columna; while: repite mientras se cumpla la condición; $r: una fila (registro) de la tabla; $resCar: resultado que devolvió una consulta
while ($r = mysqli_fetch_assoc($resCar)) {
    // (int) convierte a número entero; $subtotal: precio por cantidad; $r: una fila (registro) de la tabla
    $subtotal = (int)$r["precio_unitario"] * (int)$r["cantidad"];
    // += suma y guarda; $total: suma a pagar; $subtotal: precio por cantidad
    $total += $subtotal;
    // $r: una fila (registro) de la tabla; $subtotal: precio por cantidad
    $r["subtotal"] = $subtotal;
    // $filas: lista de filas; $r: una fila (registro) de la tabla
    $filas[] = $r;
// cierra el bloque o la lista abierta arriba
}
// aquí termina PHP y sigue HTML
?>
<?php /* <div>: caja que agrupa contenido */ ?>
<div class="container mt-4">
<?php /* <h2>: título; echo: escribe en la página; $idCarritoActual: número del carrito en uso; $idCliente: id del cliente */ ?>
    <h2 class="titulo">Carrito #<?php echo $idCarritoActual; ?> — Cliente ID #<?php echo $idCliente; ?></h2>
<?php /* <div>: caja que agrupa contenido */ ?>
    <div class="mb-3">
<?php /* <a>: enlace */ ?>
        <a href="catalogo_general.php" class="btn btn-todomoda btn-sm">Seguir viendo catálogo</a>
<?php /* <a>: enlace */ ?>
        <a href="mis_compras.php" class="btn btn-info btn-sm">Ver compras realizadas</a>
<?php /* cierra una etiqueta HTML */ ?>
    </div>

<?php /* count(): cuenta elementos; if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $filas: lista de filas */ ?>
    <?php if (count($filas) === 0): ?>
<?php /* <div>: caja que agrupa contenido; echo: escribe en la página; $idCarritoActual: número del carrito en uso */ ?>
        <div class="alert alert-light border">El carrito #<?php echo $idCarritoActual; ?> está vacío. Agregá productos desde cualquier categoría.</div>
<?php /* else: lo que se hace si no se cumplió */ ?>
    <?php else: ?>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="table-responsive">
<?php /* <table>: tabla */ ?>
            <table class="table table-bordered bg-white text-center align-middle">
<?php /* <thead>: encabezado de tabla */ ?>
                <thead>
<?php /* <tr>: fila */ ?>
                    <tr>
<?php /* <th>: celda título */ ?>
                        <th>ID</th>
<?php /* <th>: celda título */ ?>
                        <th>ID Cliente</th>
<?php /* <th>: celda título */ ?>
                        <th>ID Producto</th>
<?php /* <th>: celda título */ ?>
                        <th>Producto</th>
<?php /* <th>: celda título */ ?>
                        <th>Detalle / Marca</th>
<?php /* <th>: celda título */ ?>
                        <th>Precio unitario</th>
<?php /* <th>: celda título */ ?>
                        <th>Cantidad</th>
<?php /* <th>: celda título */ ?>
                        <th>Subtotal</th>
<?php /* <th>: celda título */ ?>
                        <th>Acciones</th>
<?php /* cierra una etiqueta HTML */ ?>
                    </tr>
<?php /* cierra una etiqueta HTML */ ?>
                </thead>
<?php /* <tbody>: cuerpo de tabla */ ?>
                <tbody>
<?php /* foreach: repite una vez por cada elemento; $filas: lista de filas; $f: una fila (registro) de la tabla */ ?>
                    <?php foreach ($filas as $f): ?>
<?php /* <tr>: fila */ ?>
                    <tr>
<?php /* <td>: celda; <strong>: negrita; echo: escribe en la página; (int) convierte a número entero; $f: una fila (registro) de la tabla */ ?>
                        <td><strong><?php echo (int)$f["id"]; ?></strong></td>
<?php /* <td>: celda; echo: escribe en la página; (int) convierte a número entero; $f: una fila (registro) de la tabla */ ?>
                        <td><?php echo (int)$f["id_cliente"]; ?></td>
<?php /* <td>: celda; <code>: texto como código; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; (int) convierte a número entero; $f: una fila (registro) de la tabla */ ?>
                        <td><?php echo (int)$f["id_producto"]; ?> (<code><?php echo htmlspecialchars($f["tabla_producto"]); ?></code>)</td>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $f: una fila (registro) de la tabla */ ?>
                        <td><?php echo htmlspecialchars($f["nombre_producto"]); ?></td>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $f: una fila (registro) de la tabla */ ?>
                        <td><?php echo htmlspecialchars($f["marca_detalle"]); ?></td>
<?php /* <td>: celda; echo: escribe en la página; number_format(): pone puntos de miles; (int) convierte a número entero; $f: una fila (registro) de la tabla */ ?>
                        <td>$<?php echo number_format((int)$f["precio_unitario"], 0, ",", "."); ?></td>
<?php /* <td>: celda */ ?>
                        <td>
<?php /* <form>: formulario que envía datos */ ?>
                            <form method="post" action="carrito_accion.php" class="d-inline-flex gap-1 justify-content-center">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                <input type="hidden" name="accion" value="actualizar_cantidad">
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $f: una fila (registro) de la tabla */ ?>
                                <input type="hidden" name="tabla_producto" value="<?php echo htmlspecialchars($f["tabla_producto"]); ?>">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $f: una fila (registro) de la tabla */ ?>
                                <input type="hidden" name="id_producto" value="<?php echo (int)$f["id_producto"]; ?>">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $f: una fila (registro) de la tabla */ ?>
                                <input type="number" name="cantidad" value="<?php echo (int)$f["cantidad"]; ?>" min="1" class="form-control form-control-sm" style="width:70px;">
<?php /* <button>: botón */ ?>
                                <button type="submit" class="btn btn-sm btn-primary">Actualizar</button>
<?php /* cierra una etiqueta HTML */ ?>
                            </form>
<?php /* cierra una etiqueta HTML */ ?>
                        </td>
<?php /* <td>: celda; echo: escribe en la página; number_format(): pone puntos de miles; $f: una fila (registro) de la tabla */ ?>
                        <td>$<?php echo number_format($f["subtotal"], 0, ",", "."); ?></td>
<?php /* <td>: celda */ ?>
                        <td>
<?php /* <form>: formulario que envía datos */ ?>
                            <form method="post" action="carrito_accion.php" class="d-inline">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                <input type="hidden" name="accion" value="eliminar">
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $f: una fila (registro) de la tabla */ ?>
                                <input type="hidden" name="tabla_producto" value="<?php echo htmlspecialchars($f["tabla_producto"]); ?>">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $f: una fila (registro) de la tabla */ ?>
                                <input type="hidden" name="id_producto" value="<?php echo (int)$f["id_producto"]; ?>">
<?php /* <button>: botón */ ?>
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
<?php /* cierra una etiqueta HTML */ ?>
                            </form>
<?php /* cierra una etiqueta HTML */ ?>
                        </td>
<?php /* cierra una etiqueta HTML */ ?>
                    </tr>
<?php /* endforeach: termina el foreach */ ?>
                    <?php endforeach; ?>
<?php /* cierra una etiqueta HTML */ ?>
                </tbody>
<?php /* cierra una etiqueta HTML */ ?>
            </table>
<?php /* cierra una etiqueta HTML */ ?>
        </div>

<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="d-flex justify-content-between align-items-center bg-white p-3 border rounded">
<?php /* <h4>: subtítulo; echo: escribe en la página; number_format(): pone puntos de miles; $total: suma a pagar */ ?>
            <h4 class="mb-0">Total de la compra: $<?php echo number_format($total, 0, ",", "."); ?></h4>
<?php /* <form>: formulario que envía datos */ ?>
            <form method="post" action="comprar.php">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                <input type="hidden" name="accion" value="confirmar_compra">
<?php /* <button>: botón */ ?>
                <button type="submit" class="btn btn-success btn-lg">Comprar</button>
<?php /* cierra una etiqueta HTML */ ?>
            </form>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* endif: termina el if */ ?>
    <?php endif; ?>
<?php /* cierra una etiqueta HTML */ ?>
</div>
<?php /* include: trae el código de otro archivo */ ?>
<?php include "footer.php"; ?>
