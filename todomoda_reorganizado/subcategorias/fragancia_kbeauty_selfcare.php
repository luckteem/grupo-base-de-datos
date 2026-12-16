<?php
// Todas las categorias usan la misma pagina dinamica.
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";
$archivoCategoria = basename(__FILE__);
$stmt = mysqli_prepare($con, "SELECT id FROM catalogo_general WHERE archivo = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $archivoCategoria);
mysqli_stmt_execute($stmt);
$fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$fila) {
    http_response_code(404);
    exit("Categoria no encontrada en el catalogo.");
}
header("Location: categoria.php?id=" . (int)$fila["id"]);
exit;
