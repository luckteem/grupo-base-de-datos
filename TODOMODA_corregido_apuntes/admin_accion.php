<?php
// GUÍA DE LECTURA: Recibe las acciones de administración y permite agregar, actualizar o eliminar registros mediante procedimientos almacenados.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if (!$esAdmin) { die("Acceso denegado: solo el administrador."); }

// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tablasValidas = [
    // Forma parte de la lógica PHP de este archivo y ejecuta la instrucción indicada.
    "accesorios", "seccion_infantil", "carteras_mochilas", "biyuteria",
    // Forma parte de la lógica PHP de este archivo y ejecuta la instrucción indicada.
    "accesorios_pelo", "cinturones", "make_up", "fragancia_kbeauty_selfcare",
    // Forma parte de la lógica PHP de este archivo y ejecuta la instrucción indicada.
    "papeleria_libro_giftcard", "invierno_botellas_loncheras", "peluches_tazas",
    // Forma parte de la lógica PHP de este archivo y ejecuta la instrucción indicada.
    "etiquetas_caracteristicas", "marcas_colaboracion", "sugerencias_regalo"
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
];

// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obtiene un dato enviado por un formulario mediante el método POST.
    $accion = $_POST["accion"] ?? "";
    // Obtiene un dato enviado por un formulario mediante el método POST.
    $tabla  = $_POST["tabla"] ?? "";
    // Obtiene un dato enviado por un formulario mediante el método POST.
    $volver = $_POST["volver"] ?? "index.php";

    // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
    if (!in_array($tabla, $tablasValidas, true)) {
        // Envía una instrucción de cabecera HTTP; en este caso se utiliza para redirigir a otra página.
        header("Location: index.php");
        // Detiene inmediatamente la ejecución del archivo PHP.
        exit;
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }

    // Obtiene un dato enviado por un formulario mediante el método POST.
    $id     = (int)($_POST["id"] ?? 0);
    // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
    $c1     = mysqli_real_escape_string($con, trim($_POST["campo1"] ?? ""));
    // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
    $c2     = mysqli_real_escape_string($con, trim($_POST["campo2"] ?? ""));
    // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
    $c3     = mysqli_real_escape_string($con, trim($_POST["campo3"] ?? ""));
    // Obtiene un dato enviado por un formulario mediante el método POST.
    $precio = max(0, (int)($_POST["precio"] ?? 0));
    // Obtiene un dato enviado por un formulario mediante el método POST.
    $stock  = max(0, (int)($_POST["stock"] ?? 0));
    // Obtiene un dato enviado por un formulario mediante el método POST.
    $etq    = (int)($_POST["id_etiqueta"] ?? 0);

    // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
    if ($accion === "agregar") {
        // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
        mysqli_query($con, "CALL sp_agregar_registro('$tabla', $etq, '$c1', '$c2', '$c3', $precio, $stock)");
    // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
    } elseif ($accion === "actualizar" && $id > 0) {
        // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
        mysqli_query($con, "CALL sp_actualizar_registro('$tabla', $id, $etq, '$c1', '$c2', '$c3', $precio, $stock)");
    // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
    } elseif ($accion === "eliminar" && $id > 0) {
        // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
        mysqli_query($con, "CALL sp_eliminar_registro('$tabla', $id)");
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }

    // Envía una instrucción de cabecera HTTP; en este caso se utiliza para redirigir a otra página.
    header("Location: " . $volver);
    // Detiene inmediatamente la ejecución del archivo PHP.
    exit;
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}

// Envía una instrucción de cabecera HTTP; en este caso se utiliza para redirigir a otra página.
header("Location: index.php");
// Detiene inmediatamente la ejecución del archivo PHP.
exit;
