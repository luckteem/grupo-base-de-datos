<?php
// GUÍA DE LECTURA: Este archivo consulta las subcategorías guardadas en la base de datos y muestra sus enlaces.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "requiere_sesion.php";
// Guarda un valor en una variable para utilizarlo más adelante.
$tituloPagina = "Catálogo General - TODOMODA";
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "header.php";

// Envía esta consulta SQL a MySQL usando la conexión disponible.
$res = mysqli_query($con, "SELECT id, subcategoria, archivo FROM catalogo_general ORDER BY id ASC");
// Aquí termina este bloque PHP y continúa el contenido de la página.
?>
<div class="container mt-4">
    <h2 class="titulo">Catálogo General</h2>
    <div class="table-responsive">
        <table class="table table-striped table-hover text-center bg-white align-middle">
            <thead>
                <tr><th>ID</th><th>Subcategoría</th><th>Ver productos</th></tr>
            </thead>
            <tbody>
                <?php while ($fila = mysqli_fetch_assoc($res)): ?>
                    <tr>
// Envía contenido desde PHP al HTML que verá el navegador.
                        <td><?php echo (int)$fila["id"]; ?></td>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                        <td><?php echo htmlspecialchars($fila["subcategoria"]); ?></td>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                        <td><a href="<?php echo htmlspecialchars($fila["archivo"]); ?>" class="btn btn-sm btn-todomoda">Ver productos &rarr;</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-todomoda">&larr; Volver al inicio</a>
    </div>
</div>
<?php include "footer.php"; ?>
