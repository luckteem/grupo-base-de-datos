<?php
// Elimina del catalogo las categorias cuya tabla de productos ya no existe.
function limpiarCategoriasSinTabla($con) {
    $resultado = mysqli_query($con, "SELECT id, archivo FROM catalogo_general");
    if (!$resultado) return;

    $consultaExiste = mysqli_prepare($con, "SELECT COUNT(*) AS cantidad FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?");
    $consultaBorrar = mysqli_prepare($con, "DELETE FROM catalogo_general WHERE id = ?");
    if (!$consultaExiste || !$consultaBorrar) return;

    while ($categoria = mysqli_fetch_assoc($resultado)) {
        $archivo = (string)$categoria["archivo"];

        // Solo procesa nombres de archivo seguros, como perfumes.php.
        if (!preg_match('/^([a-zA-Z0-9_]+)\.php$/i', $archivo, $coincidencia)) {
            continue;
        }

        $tabla = $coincidencia[1];
        mysqli_stmt_bind_param($consultaExiste, "s", $tabla);
        mysqli_stmt_execute($consultaExiste);
        $existe = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($consultaExiste))["cantidad"] > 0;

        if (!$existe) {
            $id = (int)$categoria["id"];
            mysqli_stmt_bind_param($consultaBorrar, "i", $id);
            mysqli_stmt_execute($consultaBorrar);
        }
    }

    mysqli_stmt_close($consultaExiste);
    mysqli_stmt_close($consultaBorrar);
}
?>
