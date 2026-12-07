<?php
// GUÍA DE LECTURA: Este archivo consulta el historial de compras y agrupa los artículos por número de compra.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "requiere_sesion.php";
// Guarda un valor en una variable para utilizarlo más adelante.
$tituloPagina = "Mis compras - TODOMODA";
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "header.php";

// Lee un dato recibido en la dirección URL mediante GET.
$compraDestacada = isset($_GET["compra"]) ? (int)$_GET["compra"] : 0;

// Esta instrucción SQL inserta, modifica, elimina, consulta o ejecuta datos en la base de datos.
$sql = "SELECT c.*, u.nombre AS nombre_cliente
        FROM compras c
        LEFT JOIN usuarios u ON c.id_cliente = u.id";
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
if (!$esAdmin) {
// Guarda un valor en una variable para utilizarlo más adelante.
    $sql .= " WHERE c.id_cliente = $idCliente";
}
// Guarda un valor en una variable para utilizarlo más adelante.
$sql .= " ORDER BY c.id_compra DESC, c.id_producto ASC";

// Envía esta consulta SQL a MySQL usando la conexión disponible.
$res = mysqli_query($con, $sql);
// Guarda un valor en una variable para utilizarlo más adelante.
$comprasAgrupadas = [];

// Obtiene la siguiente fila del resultado como un arreglo asociativo.
while ($fila = mysqli_fetch_assoc($res)) {
// Guarda un valor en una variable para utilizarlo más adelante.
    $idC = (int)$fila["id_compra"];
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if (!isset($comprasAgrupadas[$idC])) {
// Guarda un valor en una variable para utilizarlo más adelante.
        $comprasAgrupadas[$idC] = [
            "id_compra" => $idC,
            "id_cliente" => (int)$fila["id_cliente"],
            "nombre_cliente" => $fila["nombre_cliente"] ?: ("Cliente #" . (int)$fila["id_cliente"]),
            "fecha_compra" => $fila["fecha_compra"],
            "total" => 0,
            "items" => []
        ];
    }
// Guarda un valor en una variable para utilizarlo más adelante.
    $comprasAgrupadas[$idC]["total"] += (int)$fila["subtotal"];
// Guarda un valor en una variable para utilizarlo más adelante.
    $comprasAgrupadas[$idC]["items"][] = $fila;
}
// Aquí termina este bloque PHP y continúa el contenido de la página.
?>
<div class="container mt-4">
    <h2 class="titulo">Resumen de compras realizadas</h2>
    <div class="mb-3">
        <a href="catalogo_general.php" class="btn btn-todomoda btn-sm">Volver al catálogo</a>
        <a href="carrito.php" class="btn btn-primary btn-sm">Ir al carrito</a>
    </div>

    <?php if ($compraDestacada > 0): ?>
// Envía contenido desde PHP al HTML que verá el navegador.
        <div class="alert alert-success">Compra #<?php echo $compraDestacada; ?> confirmada y guardada con todos sus productos.</div>
    <?php endif; ?>

    <?php if (count($comprasAgrupadas) === 0): ?>
        <div class="alert alert-light border">Todavía no hay compras registradas.</div>
    <?php else: ?>
        <?php foreach ($comprasAgrupadas as $comp):
// Guarda un valor en una variable para utilizarlo más adelante.
            $partesFrase = [];
// Recorre los elementos de un arreglo, uno por uno.
            foreach ($comp["items"] as $d) {
// Guarda un valor en una variable para utilizarlo más adelante.
                $partesFrase[] = $d["nombre_producto"] . " (" . $d["marca_detalle"] . ") a $" . number_format((int)$d["subtotal"], 0, ",", ".");
            }
// Guarda un valor en una variable para utilizarlo más adelante.
            $textoResumen = "Compra id" . $comp["id_compra"] . " cliente " . $comp["nombre_cliente"] . ", compro: " . implode(", ", $partesFrase);
// Aquí termina este bloque PHP y continúa el contenido de la página.
        ?>
            <div class="card mb-3 card-todomoda">
                <div class="card-header fw-bold">
                    Compra #<?php echo $comp["id_compra"]; ?> — Cliente ID #<?php echo $comp["id_cliente"]; ?> (<?php echo htmlspecialchars($comp["nombre_cliente"]); ?>) — <?php echo htmlspecialchars($comp["fecha_compra"]); ?>
                </div>
                <div class="card-body bg-white">
                    <p class="mb-1"><strong><?php echo htmlspecialchars($textoResumen); ?></strong></p>
                    <p class="mb-3 text-success fw-bold">Total de la compra: $<?php echo number_format($comp["total"], 0, ",", "."); ?></p>

                    <table class="table table-sm mb-0 text-center">
                        <thead>
                            <tr>
                                <th>ID Compra</th>
                                <th>ID Cliente</th>
                                <th>ID Producto</th>
                                <th>Producto</th>
                                <th>Detalle / Marca</th>
                                <th>Precio unitario</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($comp["items"] as $d): ?>
                                <tr>
// Envía contenido desde PHP al HTML que verá el navegador.
                                    <td><strong><?php echo (int)$d["id_compra"]; ?></strong></td>
// Envía contenido desde PHP al HTML que verá el navegador.
                                    <td><?php echo (int)$d["id_cliente"]; ?></td>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                    <td><?php echo (int)$d["id_producto"]; ?> (<code><?php echo htmlspecialchars($d["tabla_producto"]); ?></code>)</td>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                    <td><?php echo htmlspecialchars($d["nombre_producto"]); ?></td>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                    <td><?php echo htmlspecialchars($d["marca_detalle"]); ?></td>
// Envía contenido desde PHP al HTML que verá el navegador.
                                    <td>$<?php echo number_format((int)$d["precio_unitario"], 0, ",", "."); ?></td>
// Envía contenido desde PHP al HTML que verá el navegador.
                                    <td><?php echo (int)$d["cantidad"]; ?></td>
// Envía contenido desde PHP al HTML que verá el navegador.
                                    <td>$<?php echo number_format((int)$d["subtotal"], 0, ",", "."); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include "footer.php"; ?>
