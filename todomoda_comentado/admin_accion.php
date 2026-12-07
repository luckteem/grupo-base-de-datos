<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "requiere_sesion.php";

// if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador
if (!$esAdmin) {
    // die(): muestra un mensaje y detiene todo
    die("Acceso denegado: solo los administradores pueden editar registros.");
// cierra el bloque o la lista abierta arriba
}

// $tablasCatalogo: lista de tablas permitidas
$tablasCatalogo = [
    // continúa la instrucción o lista anterior
    "accesorios" => ["tipo", "color"],
    // continúa la instrucción o lista anterior
    "seccion_infantil" => ["personaje", "producto"],
    // continúa la instrucción o lista anterior
    "carteras_mochilas" => ["modelo"],
    // continúa la instrucción o lista anterior
    "biyuteria" => ["producto", "material"],
    // continúa la instrucción o lista anterior
    "accesorios_pelo" => ["producto"],
    // continúa la instrucción o lista anterior
    "cinturones" => ["producto", "talle", "color"],
    // continúa la instrucción o lista anterior
    "make_up" => ["producto"],
    // continúa la instrucción o lista anterior
    "fragancia_kbeauty_selfcare" => ["categoria", "producto"],
    // continúa la instrucción o lista anterior
    "papeleria_libro_giftcard" => ["producto", "uso_tipo"],
    // continúa la instrucción o lista anterior
    "invierno_botellas_loncheras" => ["producto", "temporada"],
    // continúa la instrucción o lista anterior
    "peluches_tazas" => ["producto", "personaje"],
    // continúa la instrucción o lista anterior
    "etiquetas_caracteristicas" => ["hashtag"],
    // continúa la instrucción o lista anterior
    "marcas_colaboracion" => ["marca", "coleccion"],
    // continúa la instrucción o lista anterior
    "sugerencias_regalo" => ["para_quien", "idea"]
// cierra el bloque o la lista abierta arriba
];

// $subcategoriasConCatalogo: relación entre tabla y número de categoría
$subcategoriasConCatalogo = [
    // continúa la instrucción o lista anterior
    "accesorios" => 1,
    // continúa la instrucción o lista anterior
    "seccion_infantil" => 2,
    // continúa la instrucción o lista anterior
    "carteras_mochilas" => 3,
    // continúa la instrucción o lista anterior
    "biyuteria" => 4,
    // continúa la instrucción o lista anterior
    "accesorios_pelo" => 5,
    // continúa la instrucción o lista anterior
    "cinturones" => 6,
    // continúa la instrucción o lista anterior
    "make_up" => 7,
    // continúa la instrucción o lista anterior
    "fragancia_kbeauty_selfcare" => 8,
    // continúa la instrucción o lista anterior
    "papeleria_libro_giftcard" => 9,
    // continúa la instrucción o lista anterior
    "invierno_botellas_loncheras" => 10,
    // continúa la instrucción o lista anterior
    "peluches_tazas" => 11
// cierra el bloque o la lista abierta arriba
];

// if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $_SERVER: información del servidor y del pedido
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ?? usa lo de la derecha si no existe lo de la izquierda; $accion: qué botón o tarea se pidió; $_POST: datos enviados por un formulario
    $accion = $_POST["accion"] ?? "";
    // ?? usa lo de la derecha si no existe lo de la izquierda; $tabla: nombre de la tabla; $_POST: datos enviados por un formulario
    $tabla  = $_POST["tabla"] ?? "";
    // ?? usa lo de la derecha si no existe lo de la izquierda; $volver: página a la que se regresa; $_POST: datos enviados por un formulario
    $volver = $_POST["volver"] ?? "index.php";

    // array_key_exists(): busca una clave en una lista; if: ejecuta solo si la condición es verdadera; $tabla: nombre de la tabla; $tablasCatalogo: lista de tablas permitidas
    if (!array_key_exists($tabla, $tablasCatalogo)) {
        // header("Location: ..."): redirige a otra página
        header("Location: index.php");
        // exit: detiene el programa
        exit;
    // cierra el bloque o la lista abierta arriba
    }

    // $camposTexto: columnas de texto de la tabla; $tablasCatalogo: lista de tablas permitidas; $tabla: nombre de la tabla
    $camposTexto = $tablasCatalogo[$tabla];
    // array_key_exists(): busca una clave en una lista; $esSubcatProducto: verdadero si la tabla es de productos; $tabla: nombre de la tabla; $subcategoriasConCatalogo: relación entre tabla y número de categoría
    $esSubcatProducto = array_key_exists($tabla, $subcategoriasConCatalogo);

    // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $accion: qué botón o tarea se pidió
    if ($accion === "eliminar") {
        // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $id: número identificador; $_POST: datos enviados por un formulario
        $id = (int)($_POST["id"] ?? 0);
        // if: ejecuta solo si la condición es verdadera; $id: número identificador
        if ($id > 0) {
            // mysqli_query(): envía una consulta a la base; DELETE borra registros; FROM indica la tabla; WHERE filtra cuáles; $con: la conexión con la base de datos; $tabla: nombre de la tabla; $id: número identificador
            mysqli_query($con, "DELETE FROM `$tabla` WHERE id = $id");
        // cierra el bloque o la lista abierta arriba
        }
        // header("Location: ..."): redirige a otra página; $volver: página a la que se regresa
        header("Location: " . $volver);
        // exit: detiene el programa
        exit;
    // cierra el bloque o la lista abierta arriba
    }

    // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $accion: qué botón o tarea se pidió
    if ($accion === "agregar") {
        // if: ejecuta solo si la condición es verdadera; $esSubcatProducto: verdadero si la tabla es de productos
        if ($esSubcatProducto) {
            // $idCatalogo: número de la categoría; $subcategoriasConCatalogo: relación entre tabla y número de categoría; $tabla: nombre de la tabla
            $idCatalogo = $subcategoriasConCatalogo[$tabla];
            // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $idEtiqueta: número (id) de etiqueta; $_POST: datos enviados por un formulario
            $idEtiqueta = (int)($_POST["id_etiqueta"] ?? 0);
            // $etqSql: id de etiqueta o NULL para el SQL; $idEtiqueta: número (id) de etiqueta
            $etqSql = $idEtiqueta > 0 ? $idEtiqueta : "NULL";
            // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $precio: precio; $_POST: datos enviados por un formulario
            $precio = (int)($_POST["precio"] ?? 0);
            // max(): elige el número más grande; ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $stock: unidades disponibles; $_POST: datos enviados por un formulario
            $stock = max(0, (int)($_POST["stock"] ?? 0));

            // $cols: lista de columnas para el INSERT
            $cols = ["id_catalogo", "id_etiqueta"];
            // $vals: lista de valores para el INSERT; $idCatalogo: número de la categoría; $etqSql: id de etiqueta o NULL para el SQL
            $vals = [$idCatalogo, $etqSql];

            // foreach: repite una vez por cada elemento; $camposTexto: columnas de texto de la tabla; $col: nombre de una columna
            foreach ($camposTexto as $col) {
                // $cols: lista de columnas para el INSERT; $col: nombre de una columna
                $cols[] = "`$col`";
                // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; trim(): quita espacios al principio y al final; ?? usa lo de la derecha si no existe lo de la izquierda; $vals: lista de valores para el INSERT; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario; $col: nombre de una columna
                $vals[] = "'" . mysqli_real_escape_string($con, trim($_POST[$col] ?? "")) . "'";
            // cierra el bloque o la lista abierta arriba
            }
            // $cols: lista de columnas para el INSERT
            $cols[] = "precio";
            // $cols: lista de columnas para el INSERT
            $cols[] = "stock";
            // $vals: lista de valores para el INSERT; $precio: precio
            $vals[] = $precio;
            // $vals: lista de valores para el INSERT; $stock: unidades disponibles
            $vals[] = $stock;

            // mysqli_query(): envía una consulta a la base; implode(): une una lista en un texto; INSERT INTO añade un registro; VALUES son los datos a guardar; $con: la conexión con la base de datos; $tabla: nombre de la tabla; $cols: lista de columnas para el INSERT; $vals: lista de valores para el INSERT
            mysqli_query($con, "INSERT INTO `$tabla` (" . implode(", ", $cols) . ") VALUES (" . implode(", ", $vals) . ")");
        // else: lo que se hace si no se cumplió
        } else {
            // $cols: lista de columnas para el INSERT
            $cols = [];
            // $vals: lista de valores para el INSERT
            $vals = [];
            // foreach: repite una vez por cada elemento; $camposTexto: columnas de texto de la tabla; $col: nombre de una columna
            foreach ($camposTexto as $col) {
                // $cols: lista de columnas para el INSERT; $col: nombre de una columna
                $cols[] = "`$col`";
                // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; trim(): quita espacios al principio y al final; ?? usa lo de la derecha si no existe lo de la izquierda; $vals: lista de valores para el INSERT; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario; $col: nombre de una columna
                $vals[] = "'" . mysqli_real_escape_string($con, trim($_POST[$col] ?? "")) . "'";
            // cierra el bloque o la lista abierta arriba
            }
            // mysqli_query(): envía una consulta a la base; implode(): une una lista en un texto; INSERT INTO añade un registro; VALUES son los datos a guardar; $con: la conexión con la base de datos; $tabla: nombre de la tabla; $cols: lista de columnas para el INSERT; $vals: lista de valores para el INSERT
            mysqli_query($con, "INSERT INTO `$tabla` (" . implode(", ", $cols) . ") VALUES (" . implode(", ", $vals) . ")");
        // cierra el bloque o la lista abierta arriba
        }

        // header("Location: ..."): redirige a otra página; $volver: página a la que se regresa
        header("Location: " . $volver);
        // exit: detiene el programa
        exit;
    // cierra el bloque o la lista abierta arriba
    }

    // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $accion: qué botón o tarea se pidió
    if ($accion === "editar") {
        // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $id: número identificador; $_POST: datos enviados por un formulario
        $id = (int)($_POST["id"] ?? 0);
        // if: ejecuta solo si la condición es verdadera; $id: número identificador
        if ($id > 0) {
            // $sets: lista de cambios para el UPDATE
            $sets = [];
            // foreach: repite una vez por cada elemento; $camposTexto: columnas de texto de la tabla; $col: nombre de una columna
            foreach ($camposTexto as $col) {
                // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; trim(): quita espacios al principio y al final; ?? usa lo de la derecha si no existe lo de la izquierda; $valEsc: valor preparado para SQL; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario; $col: nombre de una columna
                $valEsc = mysqli_real_escape_string($con, trim($_POST[$col] ?? ""));
                // $sets: lista de cambios para el UPDATE; $col: nombre de una columna; $valEsc: valor preparado para SQL
                $sets[] = "`$col` = '$valEsc'";
            // cierra el bloque o la lista abierta arriba
            }

            // if: ejecuta solo si la condición es verdadera; $esSubcatProducto: verdadero si la tabla es de productos
            if ($esSubcatProducto) {
                // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $idEtiqueta: número (id) de etiqueta; $_POST: datos enviados por un formulario
                $idEtiqueta = (int)($_POST["id_etiqueta"] ?? 0);
                // $etqSql: id de etiqueta o NULL para el SQL; $idEtiqueta: número (id) de etiqueta
                $etqSql = $idEtiqueta > 0 ? $idEtiqueta : "NULL";
                // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $precio: precio; $_POST: datos enviados por un formulario
                $precio = (int)($_POST["precio"] ?? 0);
                // max(): elige el número más grande; ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $stock: unidades disponibles; $_POST: datos enviados por un formulario
                $stock = max(0, (int)($_POST["stock"] ?? 0));

                // $sets: lista de cambios para el UPDATE; $etqSql: id de etiqueta o NULL para el SQL
                $sets[] = "id_etiqueta = $etqSql";
                // $sets: lista de cambios para el UPDATE; $precio: precio
                $sets[] = "precio = $precio";
                // $sets: lista de cambios para el UPDATE; $stock: unidades disponibles
                $sets[] = "stock = $stock";
            // cierra el bloque o la lista abierta arriba
            }

            // mysqli_query(): envía una consulta a la base; implode(): une una lista en un texto; UPDATE modifica registros; WHERE filtra cuáles; SET indica los nuevos valores; $con: la conexión con la base de datos; $tabla: nombre de la tabla; $sets: lista de cambios para el UPDATE; $id: número identificador
            mysqli_query($con, "UPDATE `$tabla` SET " . implode(", ", $sets) . " WHERE id = $id");
        // cierra el bloque o la lista abierta arriba
        }

        // header("Location: ..."): redirige a otra página; $volver: página a la que se regresa
        header("Location: " . $volver);
        // exit: detiene el programa
        exit;
    // cierra el bloque o la lista abierta arriba
    }
// cierra el bloque o la lista abierta arriba
}

// header("Location: ..."): redirige a otra página
header("Location: index.php");
// exit: detiene el programa
exit;
