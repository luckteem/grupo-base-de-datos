<?php
// Las categorias registradas en catalogo_general se consideran tablas de productos.
$tablasProductos = [];
$resultadoTablas = mysqli_query($con, "SELECT archivo FROM catalogo_general");
if ($resultadoTablas) {
    while ($filaTabla = mysqli_fetch_assoc($resultadoTablas)) {
        $nombreTabla = preg_replace('/\.php$/i', '', $filaTabla["archivo"]);
        if (preg_match('/^[a-zA-Z0-9_]+$/', $nombreTabla)) {
            $tablasProductos[] = $nombreTabla;
        }
    }
}
$tablasExtra = ["etiquetas_caracteristicas", "marcas_colaboracion", "sugerencias_regalo"];
