<?php
// Agrega, modifica o elimina productos de cualquier categoria del catalogo.
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

if (!$esAdmin) {
    http_response_code(403);
    exit("Acceso denegado.");
}

$categoriaId = (int)($_POST["categoria_id"] ?? 0);
$stmt = mysqli_prepare($con, "SELECT id, archivo FROM catalogo_general WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $categoriaId);
mysqli_stmt_execute($stmt);
$categoria = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$categoria) exit("Categoria no encontrada.");

$tabla = preg_replace('/\.php$/i', '', $categoria["archivo"]);
if (!preg_match('/^[a-zA-Z0-9_]+$/', $tabla)) exit("Nombre de tabla no valido.");

$columnas = [];
$resultado = mysqli_query($con, "SHOW COLUMNS FROM `$tabla`");
if (!$resultado) exit("No se pudo leer la estructura de la tabla.");
while ($columna = mysqli_fetch_assoc($resultado)) {
    if (preg_match('/^[a-zA-Z0-9_]+$/', $columna["Field"])) $columnas[$columna["Field"]] = $columna;
}
foreach (["id", "id_catalogo", "precio", "stock"] as $obligatoria) {
    if (!isset($columnas[$obligatoria])) exit("Falta la columna obligatoria: $obligatoria");
}

$campos = [];
foreach ($columnas as $nombre => $detalle) {
    if (!in_array($nombre, ["id", "id_catalogo", "id_etiqueta"], true)) $campos[$nombre] = $detalle;
}

function ejecutarConsultaDinamica($con, $sql, $valores) {
    $stmt = mysqli_prepare($con, $sql);
    if (!$stmt) return false;
    if (count($valores) > 0) {
        $tipos = str_repeat("s", count($valores));
        $referencias = [];
        foreach ($valores as $i => &$valor) $referencias[$i] = &$valor;
        array_unshift($referencias, $tipos);
        call_user_func_array([$stmt, "bind_param"], $referencias);
    }
    return mysqli_stmt_execute($stmt);
}

$accion = $_POST["accion"] ?? "";
$id = (int)($_POST["id"] ?? 0);
$valoresCampos = $_POST["campos"] ?? [];

if ($accion === "eliminar" && $id > 0) {
    ejecutarConsultaDinamica($con, "DELETE FROM `$tabla` WHERE id = ? AND id_catalogo = ?", [$id, $categoriaId]);
} elseif ($accion === "agregar" || ($accion === "actualizar" && $id > 0)) {
    $nombres = [];
    $valores = [];
    foreach ($campos as $nombre => $detalle) {
        $nombres[] = $nombre;
        if ($nombre === "precio" || $nombre === "stock") {
            $valores[] = max(0, (int)($valoresCampos[$nombre] ?? $_POST[$nombre] ?? 0));
        } else {
            $valores[] = trim((string)($valoresCampos[$nombre] ?? ""));
        }
    }

    if (isset($columnas["id_etiqueta"])) {
        array_unshift($nombres, "id_etiqueta");
        array_unshift($valores, ($_POST["id_etiqueta"] ?? "") === "" ? null : (int)$_POST["id_etiqueta"]);
    }

    if ($accion === "agregar") {
        array_unshift($nombres, "id_catalogo");
        array_unshift($valores, $categoriaId);
        $listaColumnas = implode(", ", array_map(function($n) { return "`$n`"; }, $nombres));
        $marcas = implode(", ", array_fill(0, count($valores), "?"));
        ejecutarConsultaDinamica($con, "INSERT INTO `$tabla` ($listaColumnas) VALUES ($marcas)", $valores);
    } else {
        $asignaciones = [];
        foreach ($nombres as $nombre) $asignaciones[] = "`$nombre` = ?";
        $valores[] = $id;
        $valores[] = $categoriaId;
        ejecutarConsultaDinamica($con, "UPDATE `$tabla` SET " . implode(", ", $asignaciones) . " WHERE id = ? AND id_catalogo = ?", $valores);
    }
}

header("Location: ../subcategorias/categoria.php?id=" . $categoriaId);
exit;
