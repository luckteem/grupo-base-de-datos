<?php
// GUÍA DE LECTURA: Esta es la página principal: muestra accesos al catálogo y a las distintas secciones de TODOMODA.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "requiere_sesion.php";
// Guarda un valor en una variable para utilizarlo más adelante.
$tituloPagina = "Inicio - TODOMODA";
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "header.php";

// Envía esta consulta SQL a MySQL usando la conexión disponible.
$resCat = mysqli_query($con, "SELECT id, subcategoria, archivo FROM catalogo_general ORDER BY id ASC");
// Envía esta consulta SQL a MySQL usando la conexión disponible.
$cEtiquetas = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM etiquetas_caracteristicas"))[0];
// Envía esta consulta SQL a MySQL usando la conexión disponible.
$cMarcas    = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM marcas_colaboracion"))[0];
// Envía esta consulta SQL a MySQL usando la conexión disponible.
$cRegalos   = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM sugerencias_regalo"))[0];
// Aquí termina este bloque PHP y continúa el contenido de la página.
?>
<div class="portada text-center text-white py-5">
    <h1 class="display-4 fw-bold">TODOMODA</h1>
    <p class="lead">Catálogo dinámico conectado a MySQL</p>
</div>

<div class="container mt-4">
    <h2 class="titulo">Categorías</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        <div class="col">
            <a href="catalogo_general.php" class="text-decoration-none">
                <div class="card h-100 text-center card-todomoda">
                    <div class="card-body">
                        <h5 class="card-title">Catálogo General</h5>
                        <p class="card-text text-muted">Todas las subcategorías</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="etiquetas_caracteristicas.php" class="text-decoration-none">
                <div class="card h-100 text-center card-todomoda">
                    <div class="card-body">
                        <h5 class="card-title">Etiquetas (#Hashtags)</h5>
                        <p class="card-text text-muted"><?php echo (int)$cEtiquetas; ?> etiquetas</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="marcas_colaboracion.php" class="text-decoration-none">
                <div class="card h-100 text-center card-todomoda">
                    <div class="card-body">
                        <h5 class="card-title">Marcas de Colaboración</h5>
                        <p class="card-text text-muted"><?php echo (int)$cMarcas; ?> colaboraciones</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col">
            <a href="sugerencias_regalo.php" class="text-decoration-none">
                <div class="card h-100 text-center card-todomoda">
                    <div class="card-body">
                        <h5 class="card-title">Sugerencias de Regalo</h5>
                        <p class="card-text text-muted"><?php echo (int)$cRegalos; ?> sugerencias</p>
                    </div>
                </div>
            </a>
        </div>

        <?php while ($cat = mysqli_fetch_assoc($resCat)):
// Guarda un valor en una variable para utilizarlo más adelante.
            $tablaNombre = str_replace(".php", "", $cat["archivo"]);
// Guarda un valor en una variable para utilizarlo más adelante.
            $cntProd = 0;
// Envía esta consulta SQL a MySQL usando la conexión disponible.
            $check = mysqli_query($con, "SHOW TABLES LIKE '$tablaNombre'");
// Cuenta cuántas filas devolvió la consulta.
            if (mysqli_num_rows($check) > 0) {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
                $cntProd = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM `$tablaNombre`"))[0];
            }
// Aquí termina este bloque PHP y continúa el contenido de la página.
        ?>
            <div class="col">
                <a href="<?php echo htmlspecialchars($cat["archivo"]); ?>" class="text-decoration-none">
                    <div class="card h-100 text-center card-todomoda">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo (int)$cat["id"] . ". " . htmlspecialchars($cat["subcategoria"]); ?></h5>
                            <p class="card-text text-muted"><?php echo (int)$cntProd; ?> productos</p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include "footer.php"; ?>
