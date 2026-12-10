<?php
include "requiere_sesion.php";
$tituloPagina = "Catálogo General - TODOMODA";
include "header.php";
$res = mysqli_query($con, "SELECT id, subcategoria, archivo FROM catalogo_general ORDER BY id ASC");
?>
<div class="container mt-4">
    <h2 class="titulo">Catálogo General</h2>
    <table class="table table-striped text-center bg-white align-middle">
        <tr><th>ID</th><th>Subcategoría</th><th>Ver productos</th></tr>
        <?php while ($f = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= (int)$f["id"] ?></td>
                <td><?= htmlspecialchars($f["subcategoria"]) ?></td>
                <td><a href="<?= htmlspecialchars($f["archivo"]) ?>" class="btn btn-sm btn-todomoda">Ver productos &rarr;</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php" class="btn btn-todomoda">&larr; Volver al inicio</a>
</div>
<?php include "footer.php"; ?>
