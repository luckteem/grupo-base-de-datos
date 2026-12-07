<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "requiere_sesion.php";
// $tituloPagina: título de la pestaña
$tituloPagina = "Catálogo General - TODOMODA";
// include: trae el código de otro archivo
include "header.php";

// mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; ORDER BY ordena; $res: resultado que devolvió una consulta; $con: la conexión con la base de datos
$res = mysqli_query($con, "SELECT id, subcategoria, archivo FROM catalogo_general ORDER BY id ASC");
// aquí termina PHP y sigue HTML
?>
<?php /* <div>: caja que agrupa contenido */ ?>
<div class="container mt-4">
<?php /* <h2>: título */ ?>
    <h2 class="titulo">Catálogo General</h2>
<?php /* <div>: caja que agrupa contenido */ ?>
    <div class="table-responsive">
<?php /* <table>: tabla */ ?>
        <table class="table table-striped table-hover text-center bg-white align-middle">
<?php /* <thead>: encabezado de tabla */ ?>
            <thead>
<?php /* <tr>: fila; <th>: celda título */ ?>
                <tr><th>ID</th><th>Subcategoría</th><th>Ver productos</th></tr>
<?php /* cierra una etiqueta HTML */ ?>
            </thead>
<?php /* <tbody>: cuerpo de tabla */ ?>
            <tbody>
<?php /* mysqli_fetch_assoc(): toma una fila, con los nombres de columna; while: repite mientras se cumpla la condición; $fila: una fila (registro) de la tabla; $res: resultado que devolvió una consulta */ ?>
                <?php while ($fila = mysqli_fetch_assoc($res)): ?>
<?php /* <tr>: fila */ ?>
                    <tr>
<?php /* <td>: celda; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                        <td><?php echo (int)$fila["id"]; ?></td>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
                        <td><?php echo htmlspecialchars($fila["subcategoria"]); ?></td>
<?php /* <td>: celda; <a>: enlace; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
                        <td><a href="<?php echo htmlspecialchars($fila["archivo"]); ?>" class="btn btn-sm btn-todomoda">Ver productos &rarr;</a></td>
<?php /* cierra una etiqueta HTML */ ?>
                    </tr>
<?php /* endwhile: termina el while */ ?>
                <?php endwhile; ?>
<?php /* cierra una etiqueta HTML */ ?>
            </tbody>
<?php /* cierra una etiqueta HTML */ ?>
        </table>
<?php /* cierra una etiqueta HTML */ ?>
    </div>
<?php /* <div>: caja que agrupa contenido */ ?>
    <div class="text-center mt-3">
<?php /* <a>: enlace */ ?>
        <a href="index.php" class="btn btn-todomoda">&larr; Volver al inicio</a>
<?php /* cierra una etiqueta HTML */ ?>
    </div>
<?php /* cierra una etiqueta HTML */ ?>
</div>
<?php /* include: trae el código de otro archivo */ ?>
<?php include "footer.php"; ?>
