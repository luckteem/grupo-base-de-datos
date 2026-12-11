<?php
// funciones que leen la estructura de la base de datos
$privadas = ["usuarios", "carrito", "compras"]; // solo el admin las ve, sin editar

function q($nombre) {
    return "`" . str_replace("`", "``", $nombre) . "`";
}
function filas($con, $sql) {
    $res = mysqli_query($con, $sql);
    $lista = [];
    while ($f = mysqli_fetch_assoc($res)) { $lista[] = $f; }
    return $lista;
}
function tablas($con) {
    return array_column(filas($con, "select table_name as t from information_schema.tables where table_schema = database() order by table_name"), "t");
}
function columnas($con, $tabla) {
    $t = mysqli_real_escape_string($con, $tabla);
    $cols = [];
    foreach (filas($con, "select column_name as nombre, data_type as tipo, is_nullable as nulo, column_default as defecto, column_key as clave, extra as extra, generation_expression as generada from information_schema.columns where table_schema = database() and table_name = '$t' order by ordinal_position") as $c) {
        $cols[$c["nombre"]] = $c;
    }
    return $cols;
}
function clave($cols) {
    $pk = [];
    foreach ($cols as $n => $c) { if ($c["clave"] === "PRI") { $pk[] = $n; } }
    return count($pk) === 1 ? $pk[0] : null;
}
// una tabla es de productos si tiene id, precio y stock
function es_producto($con, $tabla) {
    if (!in_array($tabla, tablas($con), true)) { return false; }
    $cols = columnas($con, $tabla);
    return clave($cols) === "id" && isset($cols["precio"], $cols["stock"]);
}
// opciones de las claves foraneas (ej: id_etiqueta muestra el hashtag)
function foraneas($con, $tabla) {
    $t = mysqli_real_escape_string($con, $tabla);
    $lista = [];
    foreach (filas($con, "select column_name as col, referenced_table_name as ref, referenced_column_name as refcol from information_schema.key_column_usage where table_schema = database() and table_name = '$t' and referenced_table_name is not null") as $fk) {
        $texto = $fk["refcol"];
        foreach (columnas($con, $fk["ref"]) as $n => $c) {
            if (in_array($c["tipo"], ["varchar", "char", "text"])) { $texto = $n; break; }
        }
        $ops = [];
        foreach (filas($con, "select " . q($fk["refcol"]) . " as v, " . q($texto) . " as x from " . q($fk["ref"])) as $o) {
            $ops[$o["v"]] = $o["x"];
        }
        $lista[$fk["col"]] = $ops;
    }
    return $lista;
}
function titulo($con, $tabla) {
    if (in_array("catalogo_general", tablas($con), true)) {
        $a = mysqli_real_escape_string($con, $tabla . ".php");
        $f = filas($con, "select * from catalogo_general where archivo = '$a'");
        if ($f && !empty($f[0]["subcategoria"])) { return $f[0]["subcategoria"]; }
    }
    return ucfirst(str_replace("_", " ", $tabla));
}
function campo($nombre, $c, $valor, $fks, $form) {
    $attr = 'form="' . $form . '" name="campo[' . htmlspecialchars($nombre) . ']" class="form-control form-control-sm"';
    $req = ($c["nulo"] === "NO" && $c["defecto"] === null) ? " required" : "";
    if (isset($fks[$nombre])) {
        $html = "<select $attr$req><option value=\"\">-</option>";
        foreach ($fks[$nombre] as $v => $x) {
            $sel = ((string)$v === (string)$valor) ? " selected" : "";
            $html .= '<option value="' . htmlspecialchars((string)$v) . "\"$sel>" . htmlspecialchars((string)$x) . "</option>";
        }
        return $html . "</select>";
    }
    $tipo = "text";
    $paso = "";
    if (in_array($c["tipo"], ["tinyint", "smallint", "mediumint", "int", "bigint", "decimal", "float", "double"])) { $tipo = "number"; $paso = ' step="any"'; }
    if ($c["tipo"] === "date") { $tipo = "date"; }
    if ($c["tipo"] === "datetime" || $c["tipo"] === "timestamp") { $tipo = "datetime-local"; $paso = ' step="1"'; }
    return "<input type=\"$tipo\"$paso $attr$req placeholder=\"" . htmlspecialchars($nombre) . '" value="' . htmlspecialchars((string)$valor) . '">';
}
