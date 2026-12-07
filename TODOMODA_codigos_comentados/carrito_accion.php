<?php
// GUÍA DE LECTURA: Este archivo procesa las acciones del carrito: agregar productos, cambiar cantidades o eliminarlos.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "requiere_sesion.php";

// Guarda un valor en una variable para utilizarlo más adelante.
$tablasValidas = [
    "accesorios",
    "seccion_infantil",
    "carteras_mochilas",
    "biyuteria",
    "accesorios_pelo",
    "cinturones",
    "make_up",
    "fragancia_kbeauty_selfcare",
    "papeleria_libro_giftcard",
    "invierno_botellas_loncheras",
    "peluches_tazas"
];

// Consulta información que el servidor proporciona sobre la solicitud actual.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
// Lee un dato enviado por un formulario mediante el método POST.
    $accion = $_POST["accion"] ?? "";

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if ($accion === "agregar") {
// Lee un dato enviado por un formulario mediante el método POST.
        $tabla    = $_POST["tabla"] ?? "";
// Lee un dato enviado por un formulario mediante el método POST.
        $idProd   = (int)($_POST["id_producto"] ?? 0);
// Lee un dato enviado por un formulario mediante el método POST.
        $cantidad = max(1, (int)($_POST["cantidad"] ?? 1));

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
        if (in_array($tabla, $tablasValidas, true) && $idProd > 0 && $idCliente > 0) {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
            $resProd = mysqli_query($con, "SELECT * FROM `$tabla` WHERE id = $idProd");
// Obtiene la siguiente fila del resultado como un arreglo asociativo.
            if ($resProd && ($prod = mysqli_fetch_assoc($resProd))) {
// Guarda un valor en una variable para utilizarlo más adelante.
                $precio = (int)$prod["precio"];
// Guarda un valor en una variable para utilizarlo más adelante.
                $nombre = "Producto";
// Guarda un valor en una variable para utilizarlo más adelante.
                $detalle = "TODOMODA";

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
                if ($tabla === "accesorios") {
// Guarda un valor en una variable para utilizarlo más adelante.
                    $nombre = $prod["tipo"];
// Guarda un valor en una variable para utilizarlo más adelante.
                    $detalle = $prod["color"];
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
                } elseif ($tabla === "seccion_infantil" || $tabla === "peluches_tazas") {
// Guarda un valor en una variable para utilizarlo más adelante.
                    $nombre = $prod["producto"];
// Guarda un valor en una variable para utilizarlo más adelante.
                    $detalle = $prod["personaje"];
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
                } elseif ($tabla === "carteras_mochilas") {
// Guarda un valor en una variable para utilizarlo más adelante.
                    $nombre = $prod["modelo"];
// Guarda un valor en una variable para utilizarlo más adelante.
                    $detalle = "Carteras y Mochilas";
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
                } elseif ($tabla === "biyuteria") {
// Guarda un valor en una variable para utilizarlo más adelante.
                    $nombre = $prod["producto"];
// Guarda un valor en una variable para utilizarlo más adelante.
                    $detalle = $prod["material"];
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
                } elseif ($tabla === "cinturones") {
// Guarda un valor en una variable para utilizarlo más adelante.
                    $nombre = $prod["producto"];
// Guarda un valor en una variable para utilizarlo más adelante.
                    $detalle = "Talle " . $prod["talle"] . " - " . $prod["color"];
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
                } elseif ($tabla === "fragancia_kbeauty_selfcare") {
// Guarda un valor en una variable para utilizarlo más adelante.
                    $nombre = $prod["producto"];
// Guarda un valor en una variable para utilizarlo más adelante.
                    $detalle = $prod["categoria"];
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
                } elseif ($tabla === "papeleria_libro_giftcard") {
// Guarda un valor en una variable para utilizarlo más adelante.
                    $nombre = $prod["producto"];
// Guarda un valor en una variable para utilizarlo más adelante.
                    $detalle = $prod["uso_tipo"];
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
                } elseif ($tabla === "invierno_botellas_loncheras") {
// Guarda un valor en una variable para utilizarlo más adelante.
                    $nombre = $prod["producto"];
// Guarda un valor en una variable para utilizarlo más adelante.
                    $detalle = $prod["temporada"];
                } else {
// Guarda un valor en una variable para utilizarlo más adelante.
                    $nombre = $prod["producto"];
                }

// Escapa caracteres especiales del texto antes de incorporarlo a esta consulta SQL.
                $nombreEsc  = mysqli_real_escape_string($con, $nombre);
// Escapa caracteres especiales del texto antes de incorporarlo a esta consulta SQL.
                $detalleEsc = mysqli_real_escape_string($con, $detalle);

// Envía esta consulta SQL a MySQL usando la conexión disponible.
                mysqli_query($con, "CALL sp_agregar_al_carrito($idCarritoActual, $idCliente, '$tabla', $idProd, '$nombreEsc', '$detalleEsc', $precio, $cantidad)");
// Repite este bloque mientras la condición sea verdadera; suele recorrer filas de una consulta.
                while (mysqli_more_results($con)) {
                    mysqli_next_result($con);
                }
            }
        }
// Redirige el navegador hacia otra página.
        header("Location: carrito.php");
// Detiene la ejecución del archivo para que no continúe el código.
        exit;
    }

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if ($accion === "actualizar_cantidad") {
// Lee un dato enviado por un formulario mediante el método POST.
        $tabla    = $_POST["tabla_producto"] ?? "";
// Lee un dato enviado por un formulario mediante el método POST.
        $idProd   = (int)($_POST["id_producto"] ?? 0);
// Lee un dato enviado por un formulario mediante el método POST.
        $cantidad = (int)($_POST["cantidad"] ?? 1);

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
        if (in_array($tabla, $tablasValidas, true) && $idProd > 0) {
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
            if ($cantidad <= 0) {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
                mysqli_query($con, "DELETE FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente AND tabla_producto = '$tabla' AND id_producto = $idProd");
            } else {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
                mysqli_query($con, "UPDATE carrito SET cantidad = $cantidad WHERE id = $idCarritoActual AND id_cliente = $idCliente AND tabla_producto = '$tabla' AND id_producto = $idProd");
            }
        }
// Redirige el navegador hacia otra página.
        header("Location: carrito.php");
// Detiene la ejecución del archivo para que no continúe el código.
        exit;
    }

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if ($accion === "eliminar") {
// Lee un dato enviado por un formulario mediante el método POST.
        $tabla  = $_POST["tabla_producto"] ?? "";
// Lee un dato enviado por un formulario mediante el método POST.
        $idProd = (int)($_POST["id_producto"] ?? 0);

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
        if (in_array($tabla, $tablasValidas, true) && $idProd > 0) {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
            mysqli_query($con, "DELETE FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente AND tabla_producto = '$tabla' AND id_producto = $idProd");
        }
// Redirige el navegador hacia otra página.
        header("Location: carrito.php");
// Detiene la ejecución del archivo para que no continúe el código.
        exit;
    }
}

// Redirige el navegador hacia otra página.
header("Location: carrito.php");
// Detiene la ejecución del archivo para que no continúe el código.
exit;
