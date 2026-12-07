<?php
// GUÍA DE LECTURA: Este archivo recibe las acciones del administrador para agregar, editar o eliminar registros.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "requiere_sesion.php";

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
if (!$esAdmin) {
    die("Acceso denegado: solo los administradores pueden editar registros.");
}

// Guarda un valor en una variable para utilizarlo más adelante.
$tablasCatalogo = [
    "accesorios" => ["tipo", "color"],
    "seccion_infantil" => ["personaje", "producto"],
    "carteras_mochilas" => ["modelo"],
    "biyuteria" => ["producto", "material"],
    "accesorios_pelo" => ["producto"],
    "cinturones" => ["producto", "talle", "color"],
    "make_up" => ["producto"],
    "fragancia_kbeauty_selfcare" => ["categoria", "producto"],
    "papeleria_libro_giftcard" => ["producto", "uso_tipo"],
    "invierno_botellas_loncheras" => ["producto", "temporada"],
    "peluches_tazas" => ["producto", "personaje"],
    "etiquetas_caracteristicas" => ["hashtag"],
    "marcas_colaboracion" => ["marca", "coleccion"],
    "sugerencias_regalo" => ["para_quien", "idea"]
];

// Guarda un valor en una variable para utilizarlo más adelante.
$subcategoriasConCatalogo = [
    "accesorios" => 1,
    "seccion_infantil" => 2,
    "carteras_mochilas" => 3,
    "biyuteria" => 4,
    "accesorios_pelo" => 5,
    "cinturones" => 6,
    "make_up" => 7,
    "fragancia_kbeauty_selfcare" => 8,
    "papeleria_libro_giftcard" => 9,
    "invierno_botellas_loncheras" => 10,
    "peluches_tazas" => 11
];

// Consulta información que el servidor proporciona sobre la solicitud actual.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
// Lee un dato enviado por un formulario mediante el método POST.
    $accion = $_POST["accion"] ?? "";
// Lee un dato enviado por un formulario mediante el método POST.
    $tabla  = $_POST["tabla"] ?? "";
// Lee un dato enviado por un formulario mediante el método POST.
    $volver = $_POST["volver"] ?? "index.php";

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if (!array_key_exists($tabla, $tablasCatalogo)) {
// Redirige el navegador hacia otra página.
        header("Location: index.php");
// Detiene la ejecución del archivo para que no continúe el código.
        exit;
    }

// Guarda un valor en una variable para utilizarlo más adelante.
    $camposTexto = $tablasCatalogo[$tabla];
// Guarda un valor en una variable para utilizarlo más adelante.
    $esSubcatProducto = array_key_exists($tabla, $subcategoriasConCatalogo);

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if ($accion === "eliminar") {
// Lee un dato enviado por un formulario mediante el método POST.
        $id = (int)($_POST["id"] ?? 0);
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
        if ($id > 0) {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
            mysqli_query($con, "DELETE FROM `$tabla` WHERE id = $id");
        }
// Redirige el navegador hacia otra página.
        header("Location: " . $volver);
// Detiene la ejecución del archivo para que no continúe el código.
        exit;
    }

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if ($accion === "agregar") {
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
        if ($esSubcatProducto) {
// Guarda un valor en una variable para utilizarlo más adelante.
            $idCatalogo = $subcategoriasConCatalogo[$tabla];
// Lee un dato enviado por un formulario mediante el método POST.
            $idEtiqueta = (int)($_POST["id_etiqueta"] ?? 0);
// Guarda un valor en una variable para utilizarlo más adelante.
            $etqSql = $idEtiqueta > 0 ? $idEtiqueta : "NULL";
// Lee un dato enviado por un formulario mediante el método POST.
            $precio = (int)($_POST["precio"] ?? 0);
// Lee un dato enviado por un formulario mediante el método POST.
            $stock = max(0, (int)($_POST["stock"] ?? 0));

// Guarda un valor en una variable para utilizarlo más adelante.
            $cols = ["id_catalogo", "id_etiqueta"];
// Guarda un valor en una variable para utilizarlo más adelante.
            $vals = [$idCatalogo, $etqSql];

// Recorre los elementos de un arreglo, uno por uno.
            foreach ($camposTexto as $col) {
// Guarda un valor en una variable para utilizarlo más adelante.
                $cols[] = "`$col`";
// Escapa caracteres especiales del texto antes de incorporarlo a esta consulta SQL.
                $vals[] = "'" . mysqli_real_escape_string($con, trim($_POST[$col] ?? "")) . "'";
            }
// Guarda un valor en una variable para utilizarlo más adelante.
            $cols[] = "precio";
// Guarda un valor en una variable para utilizarlo más adelante.
            $cols[] = "stock";
// Guarda un valor en una variable para utilizarlo más adelante.
            $vals[] = $precio;
// Guarda un valor en una variable para utilizarlo más adelante.
            $vals[] = $stock;

// Envía esta consulta SQL a MySQL usando la conexión disponible.
            mysqli_query($con, "INSERT INTO `$tabla` (" . implode(", ", $cols) . ") VALUES (" . implode(", ", $vals) . ")");
        } else {
// Guarda un valor en una variable para utilizarlo más adelante.
            $cols = [];
// Guarda un valor en una variable para utilizarlo más adelante.
            $vals = [];
// Recorre los elementos de un arreglo, uno por uno.
            foreach ($camposTexto as $col) {
// Guarda un valor en una variable para utilizarlo más adelante.
                $cols[] = "`$col`";
// Escapa caracteres especiales del texto antes de incorporarlo a esta consulta SQL.
                $vals[] = "'" . mysqli_real_escape_string($con, trim($_POST[$col] ?? "")) . "'";
            }
// Envía esta consulta SQL a MySQL usando la conexión disponible.
            mysqli_query($con, "INSERT INTO `$tabla` (" . implode(", ", $cols) . ") VALUES (" . implode(", ", $vals) . ")");
        }

// Redirige el navegador hacia otra página.
        header("Location: " . $volver);
// Detiene la ejecución del archivo para que no continúe el código.
        exit;
    }

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if ($accion === "editar") {
// Lee un dato enviado por un formulario mediante el método POST.
        $id = (int)($_POST["id"] ?? 0);
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
        if ($id > 0) {
// Guarda un valor en una variable para utilizarlo más adelante.
            $sets = [];
// Recorre los elementos de un arreglo, uno por uno.
            foreach ($camposTexto as $col) {
// Escapa caracteres especiales del texto antes de incorporarlo a esta consulta SQL.
                $valEsc = mysqli_real_escape_string($con, trim($_POST[$col] ?? ""));
// Guarda un valor en una variable para utilizarlo más adelante.
                $sets[] = "`$col` = '$valEsc'";
            }

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
            if ($esSubcatProducto) {
// Lee un dato enviado por un formulario mediante el método POST.
                $idEtiqueta = (int)($_POST["id_etiqueta"] ?? 0);
// Guarda un valor en una variable para utilizarlo más adelante.
                $etqSql = $idEtiqueta > 0 ? $idEtiqueta : "NULL";
// Lee un dato enviado por un formulario mediante el método POST.
                $precio = (int)($_POST["precio"] ?? 0);
// Lee un dato enviado por un formulario mediante el método POST.
                $stock = max(0, (int)($_POST["stock"] ?? 0));

// Guarda un valor en una variable para utilizarlo más adelante.
                $sets[] = "id_etiqueta = $etqSql";
// Guarda un valor en una variable para utilizarlo más adelante.
                $sets[] = "precio = $precio";
// Guarda un valor en una variable para utilizarlo más adelante.
                $sets[] = "stock = $stock";
            }

// Envía esta consulta SQL a MySQL usando la conexión disponible.
            mysqli_query($con, "UPDATE `$tabla` SET " . implode(", ", $sets) . " WHERE id = $id");
        }

// Redirige el navegador hacia otra página.
        header("Location: " . $volver);
// Detiene la ejecución del archivo para que no continúe el código.
        exit;
    }
}

// Redirige el navegador hacia otra página.
header("Location: index.php");
// Detiene la ejecución del archivo para que no continúe el código.
exit;
