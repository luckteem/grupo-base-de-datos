<?php
// GUÍA DE LECTURA: Procesa las acciones enviadas desde el carrito: agregar productos, cambiar cantidades o quitarlos.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";

// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tablasValidas = [
    // Forma parte de la lógica PHP de este archivo y ejecuta la instrucción indicada.
    "accesorios", "seccion_infantil", "carteras_mochilas", "biyuteria",
    // Forma parte de la lógica PHP de este archivo y ejecuta la instrucción indicada.
    "accesorios_pelo", "cinturones", "make_up", "fragancia_kbeauty_selfcare",
    // Forma parte de la lógica PHP de este archivo y ejecuta la instrucción indicada.
    "papeleria_libro_giftcard", "invierno_botellas_loncheras", "peluches_tazas"
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
];

// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obtiene un dato enviado por un formulario mediante el método POST.
    $accion = $_POST["accion"] ?? "";

    // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
    if ($accion === "agregar") {
        // Obtiene un dato enviado por un formulario mediante el método POST.
        $tabla = $_POST["tabla"] ?? "";
        // Obtiene un dato enviado por un formulario mediante el método POST.
        $idProd = (int)($_POST["id_producto"] ?? 0);
        // Obtiene un dato enviado por un formulario mediante el método POST.
        $cant = max(1, (int)($_POST["cantidad"] ?? 1));

        // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
        if (in_array($tabla, $tablasValidas, true) && $idProd > 0 && $idCliente > 0) {
            // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
            $res = mysqli_query($con, "SELECT * FROM `$tabla` WHERE id = $idProd");
            // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
            if ($res && ($p = mysqli_fetch_assoc($res))) {
                // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
                $precio  = (int)$p["precio"];
                // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
                $nombre  = $p["producto"] ?? ($p["tipo"] ?? ($p["modelo"] ?? "Producto"));
                // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
                $detalle = $p["color"] ?? ($p["personaje"] ?? ($p["material"] ?? ($p["categoria"] ?? ($p["uso_tipo"] ?? ($p["temporada"] ?? "TODOMODA")))));
                // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
                if ($tabla === "cinturones") {
                    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
                    $detalle = "Talle " . $p["talle"] . " - " . $p["color"];
                // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
                }
                // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
                $nombreEsc  = mysqli_real_escape_string($con, $nombre);
                // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
                $detalleEsc = mysqli_real_escape_string($con, $detalle);

                // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
                mysqli_query($con, "CALL sp_agregar_al_carrito($idCarritoActual, $idCliente, '$tabla', $idProd, '$nombreEsc', '$detalleEsc', $precio, $cant)");
            // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
            }
        // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
        }
    // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
    } elseif ($accion === "actualizar_cantidad") {
        // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
        $tabla  = mysqli_real_escape_string($con, $_POST["tabla_producto"] ?? "");
        // Obtiene un dato enviado por un formulario mediante el método POST.
        $idProd = (int)($_POST["id_producto"] ?? 0);
        // Obtiene un dato enviado por un formulario mediante el método POST.
        $cant   = (int)($_POST["cantidad"] ?? 1);
        // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
        if ($idProd > 0) {
            // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
            mysqli_query($con, "CALL sp_actualizar_carrito($idCarritoActual, $idCliente, '$tabla', $idProd, $cant)");
        // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
        }
    // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
    } elseif ($accion === "eliminar") {
        // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
        $tabla  = mysqli_real_escape_string($con, $_POST["tabla_producto"] ?? "");
        // Obtiene un dato enviado por un formulario mediante el método POST.
        $idProd = (int)($_POST["id_producto"] ?? 0);
        // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
        if ($idProd > 0) {
            // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
            mysqli_query($con, "CALL sp_eliminar_carrito($idCarritoActual, $idCliente, '$tabla', $idProd)");
        // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
        }
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}

// Envía una instrucción de cabecera HTTP; en este caso se utiliza para redirigir a otra página.
header("Location: carrito.php");
// Detiene inmediatamente la ejecución del archivo PHP.
exit;
