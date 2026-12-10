<?php
// GUÍA DE LECTURA: Muestra las sugerencias de regalos y permite que el administrador las gestione.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tituloPagina = "Sugerencias de Regalo - TODOMODA";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "header.php";
// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
$res = mysqli_query($con, "SELECT id, para_quien, idea FROM sugerencias_regalo ORDER BY id ASC");
?>
<div class="container mt-4">
    <h2 class="titulo">Sugerencias de Regalo</h2>
    <?php if ($esAdmin): ?>
        <form method="post" action="admin_accion.php" class="card p-3 mb-3">
            <input type="hidden" name="accion" value="agregar">
            <input type="hidden" name="tabla" value="sugerencias_regalo">
            <input type="hidden" name="volver" value="sugerencias_regalo.php">
            <input type="text" name="campo1" class="form-control mb-1" placeholder="Para quién" required>
            <input type="text" name="campo2" class="form-control mb-2" placeholder="Idea de regalo" required>
            <button class="btn btn-success">Crear</button>
        </form>
    <?php endif; ?>
    <table class="table table-striped text-center bg-white align-middle">
        <tr><th>ID</th><th>Para quién</th><th>Idea</th><?php if ($esAdmin): ?><th>Acciones</th><?php endif; ?></tr>
        <?php while ($f = mysqli_fetch_assoc($res)): $id = (int)$f["id"]; ?>
            <tr>
                <td><?= $id ?></td>
                <td><?= htmlspecialchars($f["para_quien"]) ?></td>
                <td><?= htmlspecialchars($f["idea"]) ?></td>
                <?php if ($esAdmin): ?>
                    <td>
                        <form method="post" action="admin_accion.php" class="d-inline-flex gap-1">
                            <input type="hidden" name="accion" value="actualizar">
                            <input type="hidden" name="tabla" value="sugerencias_regalo">
                            <input type="hidden" name="volver" value="sugerencias_regalo.php">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <input type="text" name="campo1" value="<?= htmlspecialchars($f["para_quien"]) ?>" class="form-control form-control-sm" required>
                            <input type="text" name="campo2" value="<?= htmlspecialchars($f["idea"]) ?>" class="form-control form-control-sm" required>
                            <button class="btn btn-sm btn-warning">Actualizar</button>
                        </form>
                        <form method="post" action="admin_accion.php" class="d-inline" onsubmit="return confirm('¿Eliminar?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="tabla" value="sugerencias_regalo">
                            <input type="hidden" name="volver" value="sugerencias_regalo.php">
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
