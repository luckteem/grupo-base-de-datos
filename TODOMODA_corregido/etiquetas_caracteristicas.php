<?php
include "requiere_sesion.php";
$tituloPagina = "Etiquetas Características - TODOMODA";
include "header.php";
$res = mysqli_query($con, "SELECT id, hashtag FROM etiquetas_caracteristicas ORDER BY id ASC");
?>
<div class="container mt-4">
    <h2 class="titulo">Etiquetas Características</h2>
    <?php if ($esAdmin): ?>
        <form method="post" action="admin_accion.php" class="card p-3 mb-3">
            <input type="hidden" name="accion" value="agregar">
            <input type="hidden" name="tabla" value="etiquetas_caracteristicas">
            <input type="hidden" name="volver" value="etiquetas_caracteristicas.php">
            <input type="text" name="campo1" class="form-control mb-2" placeholder="#NuevaEtiqueta" required>
            <button class="btn btn-success">Crear etiqueta</button>
        </form>
    <?php endif; ?>
    <table class="table table-striped text-center bg-white align-middle">
        <tr><th>ID</th><th>Hashtag</th><?php if ($esAdmin): ?><th>Acciones</th><?php endif; ?></tr>
        <?php while ($f = mysqli_fetch_assoc($res)): $id = (int)$f["id"]; ?>
            <tr>
                <td><?= $id ?></td>
                <td><span class="etiqueta"><?= htmlspecialchars($f["hashtag"]) ?></span></td>
                <?php if ($esAdmin): ?>
                    <td>
                        <form method="post" action="admin_accion.php" class="d-inline-flex gap-1">
                            <input type="hidden" name="accion" value="actualizar">
                            <input type="hidden" name="tabla" value="etiquetas_caracteristicas">
                            <input type="hidden" name="volver" value="etiquetas_caracteristicas.php">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <input type="text" name="campo1" value="<?= htmlspecialchars($f["hashtag"]) ?>" class="form-control form-control-sm" required>
                            <button class="btn btn-sm btn-warning">Actualizar</button>
                        </form>
                        <form method="post" action="admin_accion.php" class="d-inline" onsubmit="return confirm('¿Eliminar?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="tabla" value="etiquetas_caracteristicas">
                            <input type="hidden" name="volver" value="etiquetas_caracteristicas.php">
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
