<?php
// Acciones del carrito: agregar, actualizar cantidad y eliminar
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";
include $raiz . "logica/tablas.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";
    $tabla = $_POST["tabla"] ?? "";
    $idProducto = (int)($_POST["id_producto"] ?? 0);
    $cantidad = (int)($_POST["cantidad"] ?? 1);

    if (in_array($tabla, $tablasProductos) && $idProducto > 0) {
        if ($accion === "agregar") {
            $cantidad = max(1, $cantidad);
            $resultadoProducto = mysqli_query($con, "SELECT * FROM `$tabla` WHERE id = $idProducto");
            $producto = mysqli_fetch_assoc($resultadoProducto);

            if ($producto) {
                $precio = (int)$producto["precio"];
                $nombre = "Producto";
                $detalle = "TODOMODA";
                $camposTexto = [];
                foreach ($producto as $campo => $valor) {
                    if (!in_array($campo, ["id", "id_catalogo", "id_etiqueta", "precio", "stock"], true) && $valor !== null && $valor !== "") {
                        $camposTexto[] = (string)$valor;
                    }
                }
                if (isset($camposTexto[0])) $nombre = $camposTexto[0];
                if (isset($camposTexto[1])) $detalle = $camposTexto[1];
                if ($tabla === "cinturones") {
                    $detalle = "Talle " . $producto["talle"] . " - " . $producto["color"];
                }
                $nombre = mysqli_real_escape_string($con, $nombre);
                $detalle = mysqli_real_escape_string($con, $detalle);
                mysqli_query($con, "CALL sp_agregar_al_carrito($idCarritoActual, $idCliente, '$tabla', $idProducto, '$nombre', '$detalle', $precio, $cantidad)");
            }
        } elseif ($accion === "actualizar_cantidad") {
            mysqli_query($con, "CALL sp_actualizar_carrito($idCarritoActual, $idCliente, '$tabla', $idProducto, $cantidad)");
        } elseif ($accion === "eliminar") {
            mysqli_query($con, "CALL sp_eliminar_carrito($idCarritoActual, $idCliente, '$tabla', $idProducto)");
        }
    }
}

header("Location: ../carrito.php");
exit;
