<?php
include "requiere_sesion.php";
include "funciones.php";
$tituloPagina = $tituloPagina ?? "Inicio - TODOMODA";
include "header.php";
?>
<div class="portada text-center text-white py-5">
    <h1 class="display-4 fw-bold">TODOMODA</h1>
    <p class="lead">Catálogo dinámico conectado a MySQL</p>
</div>
<div class="container mt-4">
    <h2 class="titulo">Categorías</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        <?php foreach (tablas($con) as $t):
            if (in_array($t, $privadas, true) && !$esAdmin) { continue; }
            $cant = filas($con, "select count(*) as n from " . q($t))[0]["n"];
        ?>
            <div class="col"><a href="tabla.php?t=<?= urlencode($t) ?>" class="text-decoration-none"><div class="card h-100 text-center card-todomoda"><div class="card-body"><h5 class="card-title"><?= htmlspecialchars(titulo($con, $t)) ?></h5><p class="card-text text-muted"><?= (int)$cant ?> registros</p></div></div></a></div>
        <?php endforeach; ?>
    </div>
</div>
<?php include "footer.php"; ?>
