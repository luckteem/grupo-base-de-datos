<?php
// GUÍA DE LECTURA: Es la página principal: presenta accesos al catálogo y a las secciones de la tienda.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tituloPagina = "Inicio - TODOMODA";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "header.php";

// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
$resCat = mysqli_query($con, "SELECT id, subcategoria, archivo FROM catalogo_general ORDER BY id ASC");
// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
$cEtiquetas = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM etiquetas_caracteristicas"))[0];
// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
$cMarcas    = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM marcas_colaboracion"))[0];
// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
$cRegalos   = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM sugerencias_regalo"))[0];
?>
<div class="portada text-center text-white py-5">
    <h1 class="display-4 fw-bold">TODOMODA</h1>
    <p class="lead">Catálogo dinámico conectado a MySQL</p>
</div>
<div class="container mt-4">
    <h2 class="titulo">Categorías</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        <div class="col"><a href="catalogo_general.php" class="text-decoration-none"><div class="card h-100 text-center card-todomoda"><div class="card-body"><h5 class="card-title">Catálogo General</h5><p class="card-text text-muted">Todas las subcategorías</p></div></div></a></div>
        <div class="col"><a href="etiquetas_caracteristicas.php" class="text-decoration-none"><div class="card h-100 text-center card-todomoda"><div class="card-body"><h5 class="card-title">Etiquetas (#Hashtags)</h5><p class="card-text text-muted"><?= (int)$cEtiquetas ?> etiquetas</p></div></div></a></div>
        <div class="col"><a href="marcas_colaboracion.php" class="text-decoration-none"><div class="card h-100 text-center card-todomoda"><div class="card-body"><h5 class="card-title">Marcas de Colaboración</h5><p class="card-text text-muted"><?= (int)$cMarcas ?> colaboraciones</p></div></div></a></div>
        <div class="col"><a href="sugerencias_regalo.php" class="text-decoration-none"><div class="card h-100 text-center card-todomoda"><div class="card-body"><h5 class="card-title">Sugerencias de Regalo</h5><p class="card-text text-muted"><?= (int)$cRegalos ?> sugerencias</p></div></div></a></div>
        <?php while ($cat = mysqli_fetch_assoc($resCat)):
            // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
            $tbl = str_replace(".php", "", $cat["archivo"]);
            // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
            $cnt = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM `$tbl`"))[0];
        ?>
            <div class="col"><a href="<?= htmlspecialchars($cat["archivo"]) ?>" class="text-decoration-none"><div class="card h-100 text-center card-todomoda"><div class="card-body"><h5 class="card-title"><?= (int)$cat["id"] . ". " . htmlspecialchars($cat["subcategoria"]) ?></h5><p class="card-text text-muted"><?= (int)$cnt ?> productos</p></div></div></a></div>
        <?php endwhile; ?>
    </div>
</div>
<?php include "footer.php"; ?>
