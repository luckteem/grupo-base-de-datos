<?php
// GUÍA DE LECTURA: Este archivo confirma la compra, descuenta el stock y guarda los artículos en el historial.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "requiere_sesion.php";

// Lee un dato enviado por un formulario mediante el método POST.
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["accion"] ?? "") === "confirmar_compra") {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
    $qItems = mysqli_query($con, "SELECT tabla_producto, id_producto, cantidad FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente");
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if ($qItems) {
// Obtiene la siguiente fila del resultado como un arreglo asociativo.
        while ($item = mysqli_fetch_assoc($qItems)) {
// Guarda un valor en una variable para utilizarlo más adelante.
            $t = $item["tabla_producto"];
// Guarda un valor en una variable para utilizarlo más adelante.
            $idp = (int)$item["id_producto"];
// Guarda un valor en una variable para utilizarlo más adelante.
            $cant = (int)$item["cantidad"];
// Envía esta consulta SQL a MySQL usando la conexión disponible.
            mysqli_query($con, "UPDATE `$t` SET stock = GREATEST(0, stock - $cant) WHERE id = $idp");
        }
    }

// Envía esta consulta SQL a MySQL usando la conexión disponible.
    $res = mysqli_query($con, "CALL sp_confirmar_compra($idCarritoActual, $idCliente)");
// Guarda un valor en una variable para utilizarlo más adelante.
    $idCompraGenerada = 0;
// Obtiene la siguiente fila del resultado como un arreglo asociativo.
    if ($res && ($row = mysqli_fetch_assoc($res))) {
// Guarda un valor en una variable para utilizarlo más adelante.
        $idCompraGenerada = (int)$row["id_compra"];
    }
// Repite este bloque mientras la condición sea verdadera; suele recorrer filas de una consulta.
    while (mysqli_more_results($con)) {
        mysqli_next_result($con);
    }

// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
    $_SESSION["id_carrito"] = $idCarritoActual + 1;

// Redirige el navegador hacia otra página.
    header("Location: mis_compras.php?compra=" . $idCompraGenerada);
// Detiene la ejecución del archivo para que no continúe el código.
    exit;
}

// Redirige el navegador hacia otra página.
header("Location: carrito.php");
// Detiene la ejecución del archivo para que no continúe el código.
exit;
