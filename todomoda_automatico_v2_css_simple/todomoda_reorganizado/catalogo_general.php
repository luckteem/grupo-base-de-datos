<?php
$raiz = "";
include $raiz . "logica/requiere_sesion.php";
include $raiz . "logica/limpiar_catalogo.php";
limpiarCategoriasSinTabla($con);
$tituloPagina = "Catálogo General - TODOMODA";
include $raiz . "logica/header.php";

$resultadoCatalogo = mysqli_query($con, "SELECT id, subcategoria, archivo FROM catalogo_general ORDER BY id");
?>
<div class="container mt-4">
    <h2 class="titulo">Catálogo General</h2>
    <div class="table-responsive">
        <table class="table table-striped table-hover text-center bg-white align-middle">
            <tr><th>ID</th><th>Subcategoría</th><th>Ver productos</th></tr>
            <?php while ($fila = mysqli_fetch_assoc($resultadoCatalogo)): ?>
                <tr>
                    <td><?= $fila["id"] ?></td>
                    <td><?= htmlspecialchars($fila["subcategoria"]) ?></td>
                    <td><a href="subcategorias/categoria.php?id=<?= (int)$fila["id"] ?>" class="btn btn-sm btn-todomoda">Ver productos &rarr;</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-todomoda">&larr; Volver al inicio</a>
    </div>
</div>
<?php include $raiz . "logica/footer.php"; ?>
