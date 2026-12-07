<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "requiere_sesion.php";
// $tituloPagina: título de la pestaña
$tituloPagina = "Mis compras - TODOMODA";
// include: trae el código de otro archivo
include "header.php";

// isset(): revisa si existe; (int) convierte a número entero; $compraDestacada: número de la compra recién hecha; $_GET: datos que llegan por la dirección (URL)
$compraDestacada = isset($_GET["compra"]) ? (int)$_GET["compra"] : 0;

// SELECT lee datos; $sql: texto de la consulta SQL
$sql = "SELECT c.*, u.nombre AS nombre_cliente
        FROM compras c
        LEFT JOIN usuarios u ON c.id_cliente = u.id";
// if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador
if (!$esAdmin) {
    // WHERE filtra cuáles; .= agrega texto al final; $sql: texto de la consulta SQL; $idCliente: id del cliente
    $sql .= " WHERE c.id_cliente = $idCliente";
// cierra el bloque o la lista abierta arriba
}
// ORDER BY ordena; .= agrega texto al final; $sql: texto de la consulta SQL
$sql .= " ORDER BY c.id_compra DESC, c.id_producto ASC";

// mysqli_query(): envía una consulta a la base; $res: resultado que devolvió una consulta; $con: la conexión con la base de datos; $sql: texto de la consulta SQL
$res = mysqli_query($con, $sql);
// $comprasAgrupadas: compras juntadas por número
$comprasAgrupadas = [];

// mysqli_fetch_assoc(): toma una fila, con los nombres de columna; while: repite mientras se cumpla la condición; $fila: una fila (registro) de la tabla; $res: resultado que devolvió una consulta
while ($fila = mysqli_fetch_assoc($res)) {
    // (int) convierte a número entero; $idC: número de compra; $fila: una fila (registro) de la tabla
    $idC = (int)$fila["id_compra"];
    // isset(): revisa si existe; if: ejecuta solo si la condición es verdadera; $comprasAgrupadas: compras juntadas por número; $idC: número de compra
    if (!isset($comprasAgrupadas[$idC])) {
        // $comprasAgrupadas: compras juntadas por número; $idC: número de compra
        $comprasAgrupadas[$idC] = [
            // $idC: número de compra
            "id_compra" => $idC,
            // (int) convierte a número entero; $fila: una fila (registro) de la tabla
            "id_cliente" => (int)$fila["id_cliente"],
            // (int) convierte a número entero; $fila: una fila (registro) de la tabla
            "nombre_cliente" => $fila["nombre_cliente"] ?: ("Cliente #" . (int)$fila["id_cliente"]),
            // $fila: una fila (registro) de la tabla
            "fecha_compra" => $fila["fecha_compra"],
            // continúa la instrucción o lista anterior
            "total" => 0,
            // continúa la instrucción o lista anterior
            "items" => []
        // cierra el bloque o la lista abierta arriba
        ];
    // cierra el bloque o la lista abierta arriba
    }
    // (int) convierte a número entero; += suma y guarda; $comprasAgrupadas: compras juntadas por número; $idC: número de compra; $fila: una fila (registro) de la tabla
    $comprasAgrupadas[$idC]["total"] += (int)$fila["subtotal"];
    // $comprasAgrupadas: compras juntadas por número; $idC: número de compra; $fila: una fila (registro) de la tabla
    $comprasAgrupadas[$idC]["items"][] = $fila;
// cierra el bloque o la lista abierta arriba
}
// aquí termina PHP y sigue HTML
?>
<?php /* <div>: caja que agrupa contenido */ ?>
<div class="container mt-4">
<?php /* <h2>: título */ ?>
    <h2 class="titulo">Resumen de compras realizadas</h2>
<?php /* <div>: caja que agrupa contenido */ ?>
    <div class="mb-3">
<?php /* <a>: enlace */ ?>
        <a href="catalogo_general.php" class="btn btn-todomoda btn-sm">Volver al catálogo</a>
<?php /* <a>: enlace */ ?>
        <a href="carrito.php" class="btn btn-primary btn-sm">Ir al carrito</a>
<?php /* cierra una etiqueta HTML */ ?>
    </div>

<?php /* if: ejecuta solo si la condición es verdadera; $compraDestacada: número de la compra recién hecha */ ?>
    <?php if ($compraDestacada > 0): ?>
<?php /* <div>: caja que agrupa contenido; echo: escribe en la página; $compraDestacada: número de la compra recién hecha */ ?>
        <div class="alert alert-success">Compra #<?php echo $compraDestacada; ?> confirmada y guardada con todos sus productos.</div>
<?php /* endif: termina el if */ ?>
    <?php endif; ?>

<?php /* count(): cuenta elementos; if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $comprasAgrupadas: compras juntadas por número */ ?>
    <?php if (count($comprasAgrupadas) === 0): ?>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="alert alert-light border">Todavía no hay compras registradas.</div>
<?php /* else: lo que se hace si no se cumplió */ ?>
    <?php else: ?>
<?php /* foreach: repite una vez por cada elemento; $comprasAgrupadas: compras juntadas por número; $comp: una compra completa */ ?>
        <?php foreach ($comprasAgrupadas as $comp):
            // $partesFrase: trozos de texto del resumen
            $partesFrase = [];
            // foreach: repite una vez por cada elemento; $comp: una compra completa; $d: un producto de la lista
            foreach ($comp["items"] as $d) {
                // number_format(): pone puntos de miles; (int) convierte a número entero; $partesFrase: trozos de texto del resumen; $d: un producto de la lista
                $partesFrase[] = $d["nombre_producto"] . " (" . $d["marca_detalle"] . ") a $" . number_format((int)$d["subtotal"], 0, ",", ".");
            // cierra el bloque o la lista abierta arriba
            }
            // implode(): une una lista en un texto; $textoResumen: frase que resume la compra; $comp: una compra completa; $partesFrase: trozos de texto del resumen
            $textoResumen = "Compra id" . $comp["id_compra"] . " cliente " . $comp["nombre_cliente"] . ", compro: " . implode(", ", $partesFrase);
        // aquí termina PHP y sigue HTML
        ?>
<?php /* <div>: caja que agrupa contenido */ ?>
            <div class="card mb-3 card-todomoda">
<?php /* <div>: caja que agrupa contenido */ ?>
                <div class="card-header fw-bold">
<?php /* htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $comp: una compra completa */ ?>
                    Compra #<?php echo $comp["id_compra"]; ?> — Cliente ID #<?php echo $comp["id_cliente"]; ?> (<?php echo htmlspecialchars($comp["nombre_cliente"]); ?>) — <?php echo htmlspecialchars($comp["fecha_compra"]); ?>
<?php /* cierra una etiqueta HTML */ ?>
                </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                <div class="card-body bg-white">
<?php /* <p>: párrafo; <strong>: negrita; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $textoResumen: frase que resume la compra */ ?>
                    <p class="mb-1"><strong><?php echo htmlspecialchars($textoResumen); ?></strong></p>
<?php /* <p>: párrafo; echo: escribe en la página; number_format(): pone puntos de miles; $comp: una compra completa */ ?>
                    <p class="mb-3 text-success fw-bold">Total de la compra: $<?php echo number_format($comp["total"], 0, ",", "."); ?></p>

<?php /* <table>: tabla */ ?>
                    <table class="table table-sm mb-0 text-center">
<?php /* <thead>: encabezado de tabla */ ?>
                        <thead>
<?php /* <tr>: fila */ ?>
                            <tr>
<?php /* <th>: celda título */ ?>
                                <th>ID Compra</th>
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
<?php /* cierra una etiqueta HTML */ ?>
                            </tr>
<?php /* cierra una etiqueta HTML */ ?>
                        </thead>
<?php /* <tbody>: cuerpo de tabla */ ?>
                        <tbody>
<?php /* foreach: repite una vez por cada elemento; $comp: una compra completa; $d: un producto de la lista */ ?>
                            <?php foreach ($comp["items"] as $d): ?>
<?php /* <tr>: fila */ ?>
                                <tr>
<?php /* <td>: celda; <strong>: negrita; echo: escribe en la página; (int) convierte a número entero; $d: un producto de la lista */ ?>
                                    <td><strong><?php echo (int)$d["id_compra"]; ?></strong></td>
<?php /* <td>: celda; echo: escribe en la página; (int) convierte a número entero; $d: un producto de la lista */ ?>
                                    <td><?php echo (int)$d["id_cliente"]; ?></td>
<?php /* <td>: celda; <code>: texto como código; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; (int) convierte a número entero; $d: un producto de la lista */ ?>
                                    <td><?php echo (int)$d["id_producto"]; ?> (<code><?php echo htmlspecialchars($d["tabla_producto"]); ?></code>)</td>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $d: un producto de la lista */ ?>
                                    <td><?php echo htmlspecialchars($d["nombre_producto"]); ?></td>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $d: un producto de la lista */ ?>
                                    <td><?php echo htmlspecialchars($d["marca_detalle"]); ?></td>
<?php /* <td>: celda; echo: escribe en la página; number_format(): pone puntos de miles; (int) convierte a número entero; $d: un producto de la lista */ ?>
                                    <td>$<?php echo number_format((int)$d["precio_unitario"], 0, ",", "."); ?></td>
<?php /* <td>: celda; echo: escribe en la página; (int) convierte a número entero; $d: un producto de la lista */ ?>
                                    <td><?php echo (int)$d["cantidad"]; ?></td>
<?php /* <td>: celda; echo: escribe en la página; number_format(): pone puntos de miles; (int) convierte a número entero; $d: un producto de la lista */ ?>
                                    <td>$<?php echo number_format((int)$d["subtotal"], 0, ",", "."); ?></td>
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
<?php /* cierra una etiqueta HTML */ ?>
            </div>
<?php /* endforeach: termina el foreach */ ?>
        <?php endforeach; ?>
<?php /* endif: termina el if */ ?>
    <?php endif; ?>
<?php /* cierra una etiqueta HTML */ ?>
</div>
<?php /* include: trae el código de otro archivo */ ?>
<?php include "footer.php"; ?>
