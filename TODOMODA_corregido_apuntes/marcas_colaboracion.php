<?php
// GUÍA DE LECTURA: Muestra las marcas y colaboraciones y permite administrarlas si el usuario es administrador.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tituloPagina = "Marcas de Colaboración - TODOMODA";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "header.php";
// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
$res = mysqli_query($con, "SELECT id, marca, coleccion FROM marcas_colaboracion ORDER BY id ASC");
?>
<div class="container mt-4">
    <h2 class="titulo">Marcas de Colaboración</h2>
    <?php if ($esAdmin): ?>
        <form method="post" action="admin_accion.php" class="card p-3 mb-3">
            <input type="hidden" name="accion" value="agregar">
            <input type="hidden" name="tabla" value="marcas_colaboracion">
            <input type="hidden" name="volver" value="marcas_colaboracion.php">
            <input type="text" name="campo1" class="form-control mb-1" placeholder="Marca" required>
            <input type="text" name="campo2" class="form-control mb-2" placeholder="Colección" required>
            <button class="btn btn-success">Crear</button>
        </form>
    <?php endif; ?>
    <table class="table table-striped text-center bg-white align-middle">
        <tr><th>ID</th><th>Marca</th><th>Colección</th><?php if ($esAdmin): ?><th>Acciones</th><?php endif; ?></tr>
        <?php while ($f = mysqli_fetch_assoc($res)): $id = (int)$f["id"]; ?>
            <tr>
                <td><?= $id ?></td>
                <td><?= htmlspecialchars($f["marca"]) ?></td>
                <td><?= htmlspecialchars($f["coleccion"]) ?></td>
                <?php if ($esAdmin): ?>
                    <td>
                        <form method="post" action="admin_accion.php" class="d-inline-flex gap-1">
                            <input type="hidden" name="accion" value="actualizar">
                            <input type="hidden" name="tabla" value="marcas_colaboracion">
                            <input type="hidden" name="volver" value="marcas_colaboracion.php">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <input type="text" name="campo1" value="<?= htmlspecialchars($f["marca"]) ?>" class="form-control form-control-sm" required>
                            <input type="text" name="campo2" value="<?= htmlspecialchars($f["coleccion"]) ?>" class="form-control form-control-sm" required>
                            <button class="btn btn-sm btn-warning">Actualizar</button>
                        </form>
                        <form method="post" action="admin_accion.php" class="d-inline" onsubmit="return confirm('¿Eliminar?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="tabla" value="marcas_colaboracion">
                            <input type="hidden" name="volver" value="marcas_colaboracion.php">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <button class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php" class="btn btn-todomoda">&larr; Volver al inicio</a>
</div>
<?php include "footer.php"; ?>
