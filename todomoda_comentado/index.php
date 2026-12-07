<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "requiere_sesion.php";
// $tituloPagina: título de la pestaña
$tituloPagina = "Inicio - TODOMODA";
// include: trae el código de otro archivo
include "header.php";

// mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; ORDER BY ordena; $resCat: resultado que devolvió una consulta; $con: la conexión con la base de datos
$resCat = mysqli_query($con, "SELECT id, subcategoria, archivo FROM catalogo_general ORDER BY id ASC");
// mysqli_query(): envía una consulta a la base; mysqli_fetch_row(): toma una fila, con posiciones numéricas; SELECT lee datos; FROM indica la tabla; COUNT cuenta; $cEtiquetas: cantidad de etiquetas; $con: la conexión con la base de datos
$cEtiquetas = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM etiquetas_caracteristicas"))[0];
// mysqli_query(): envía una consulta a la base; mysqli_fetch_row(): toma una fila, con posiciones numéricas; SELECT lee datos; FROM indica la tabla; COUNT cuenta; $cMarcas: cantidad de marcas; $con: la conexión con la base de datos
$cMarcas    = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM marcas_colaboracion"))[0];
// mysqli_query(): envía una consulta a la base; mysqli_fetch_row(): toma una fila, con posiciones numéricas; SELECT lee datos; FROM indica la tabla; COUNT cuenta; $cRegalos: cantidad de sugerencias de regalo; $con: la conexión con la base de datos
$cRegalos   = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM sugerencias_regalo"))[0];
// aquí termina PHP y sigue HTML
?>
<?php /* <div>: caja que agrupa contenido */ ?>
<div class="portada text-center text-white py-5">
<?php /* <h1>: título principal */ ?>
    <h1 class="display-4 fw-bold">TODOMODA</h1>
<?php /* <p>: párrafo */ ?>
    <p class="lead">Catálogo dinámico conectado a MySQL</p>
<?php /* cierra una etiqueta HTML */ ?>
</div>

<?php /* <div>: caja que agrupa contenido */ ?>
<div class="container mt-4">
<?php /* <h2>: título */ ?>
    <h2 class="titulo">Categorías</h2>
<?php /* <div>: caja que agrupa contenido */ ?>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="col">
<?php /* <a>: enlace */ ?>
            <a href="catalogo_general.php" class="text-decoration-none">
<?php /* <div>: caja que agrupa contenido */ ?>
                <div class="card h-100 text-center card-todomoda">
<?php /* <div>: caja que agrupa contenido */ ?>
                    <div class="card-body">
<?php /* <h5>: subtítulo */ ?>
                        <h5 class="card-title">Catálogo General</h5>
<?php /* <p>: párrafo */ ?>
                        <p class="card-text text-muted">Todas las subcategorías</p>
<?php /* cierra una etiqueta HTML */ ?>
                    </div>
<?php /* cierra una etiqueta HTML */ ?>
                </div>
<?php /* cierra una etiqueta HTML */ ?>
            </a>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="col">
<?php /* <a>: enlace */ ?>
            <a href="etiquetas_caracteristicas.php" class="text-decoration-none">
<?php /* <div>: caja que agrupa contenido */ ?>
                <div class="card h-100 text-center card-todomoda">
<?php /* <div>: caja que agrupa contenido */ ?>
                    <div class="card-body">
<?php /* <h5>: subtítulo */ ?>
                        <h5 class="card-title">Etiquetas (#Hashtags)</h5>
<?php /* <p>: párrafo; echo: escribe en la página; (int) convierte a número entero; $cEtiquetas: cantidad de etiquetas */ ?>
                        <p class="card-text text-muted"><?php echo (int)$cEtiquetas; ?> etiquetas</p>
<?php /* cierra una etiqueta HTML */ ?>
                    </div>
<?php /* cierra una etiqueta HTML */ ?>
                </div>
<?php /* cierra una etiqueta HTML */ ?>
            </a>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="col">
<?php /* <a>: enlace */ ?>
            <a href="marcas_colaboracion.php" class="text-decoration-none">
<?php /* <div>: caja que agrupa contenido */ ?>
                <div class="card h-100 text-center card-todomoda">
<?php /* <div>: caja que agrupa contenido */ ?>
                    <div class="card-body">
<?php /* <h5>: subtítulo */ ?>
                        <h5 class="card-title">Marcas de Colaboración</h5>
<?php /* <p>: párrafo; echo: escribe en la página; (int) convierte a número entero; $cMarcas: cantidad de marcas */ ?>
                        <p class="card-text text-muted"><?php echo (int)$cMarcas; ?> colaboraciones</p>
<?php /* cierra una etiqueta HTML */ ?>
                    </div>
<?php /* cierra una etiqueta HTML */ ?>
                </div>
<?php /* cierra una etiqueta HTML */ ?>
            </a>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="col">
<?php /* <a>: enlace */ ?>
            <a href="sugerencias_regalo.php" class="text-decoration-none">
<?php /* <div>: caja que agrupa contenido */ ?>
                <div class="card h-100 text-center card-todomoda">
<?php /* <div>: caja que agrupa contenido */ ?>
                    <div class="card-body">
<?php /* <h5>: subtítulo */ ?>
                        <h5 class="card-title">Sugerencias de Regalo</h5>
<?php /* <p>: párrafo; echo: escribe en la página; (int) convierte a número entero; $cRegalos: cantidad de sugerencias de regalo */ ?>
                        <p class="card-text text-muted"><?php echo (int)$cRegalos; ?> sugerencias</p>
<?php /* cierra una etiqueta HTML */ ?>
                    </div>
<?php /* cierra una etiqueta HTML */ ?>
                </div>
<?php /* cierra una etiqueta HTML */ ?>
            </a>
<?php /* cierra una etiqueta HTML */ ?>
        </div>

<?php /* mysqli_fetch_assoc(): toma una fila, con los nombres de columna; while: repite mientras se cumpla la condición; $cat: una categoría leída de la base; $resCat: resultado que devolvió una consulta */ ?>
        <?php while ($cat = mysqli_fetch_assoc($resCat)):
            // str_replace(): reemplaza texto; $tablaNombre: nombre de la tabla; $cat: una categoría leída de la base
            $tablaNombre = str_replace(".php", "", $cat["archivo"]);
            // $cntProd: cantidad de productos
            $cntProd = 0;
            // mysqli_query(): envía una consulta a la base; $check: resultado de revisar si la tabla existe; $con: la conexión con la base de datos; $tablaNombre: nombre de la tabla
            $check = mysqli_query($con, "SHOW TABLES LIKE '$tablaNombre'");
            // mysqli_num_rows(): cuenta las filas encontradas; if: ejecuta solo si la condición es verdadera; $check: resultado de revisar si la tabla existe
            if (mysqli_num_rows($check) > 0) {
                // mysqli_query(): envía una consulta a la base; mysqli_fetch_row(): toma una fila, con posiciones numéricas; SELECT lee datos; FROM indica la tabla; COUNT cuenta; $cntProd: cantidad de productos; $con: la conexión con la base de datos; $tablaNombre: nombre de la tabla
                $cntProd = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM `$tablaNombre`"))[0];
            // cierra el bloque o la lista abierta arriba
            }
        // aquí termina PHP y sigue HTML
        ?>
<?php /* <div>: caja que agrupa contenido */ ?>
            <div class="col">
<?php /* <a>: enlace; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $cat: una categoría leída de la base */ ?>
                <a href="<?php echo htmlspecialchars($cat["archivo"]); ?>" class="text-decoration-none">
<?php /* <div>: caja que agrupa contenido */ ?>
                    <div class="card h-100 text-center card-todomoda">
<?php /* <div>: caja que agrupa contenido */ ?>
                        <div class="card-body">
<?php /* <h5>: subtítulo; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; (int) convierte a número entero; $cat: una categoría leída de la base */ ?>
                            <h5 class="card-title"><?php echo (int)$cat["id"] . ". " . htmlspecialchars($cat["subcategoria"]); ?></h5>
<?php /* <p>: párrafo; echo: escribe en la página; (int) convierte a número entero; $cntProd: cantidad de productos */ ?>
                            <p class="card-text text-muted"><?php echo (int)$cntProd; ?> productos</p>
<?php /* cierra una etiqueta HTML */ ?>
                        </div>
<?php /* cierra una etiqueta HTML */ ?>
                    </div>
<?php /* cierra una etiqueta HTML */ ?>
                </a>
<?php /* cierra una etiqueta HTML */ ?>
            </div>
<?php /* endwhile: termina el while */ ?>
        <?php endwhile; ?>
<?php /* cierra una etiqueta HTML */ ?>
    </div>
<?php /* cierra una etiqueta HTML */ ?>
</div>
<?php /* include: trae el código de otro archivo */ ?>
<?php include "footer.php"; ?>
