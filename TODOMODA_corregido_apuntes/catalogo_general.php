<?php
// GUÍA DE LECTURA: Consulta las subcategorías registradas y muestra enlaces a sus páginas.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tituloPagina = "Catálogo General - TODOMODA";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "header.php";
// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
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
