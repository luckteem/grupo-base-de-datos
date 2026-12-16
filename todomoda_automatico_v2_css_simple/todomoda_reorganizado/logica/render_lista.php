<?php
// Dibuja las listas simples (hashtags, colaboraciones y regalos).
// Antes la página define: $tabla, $titulo y $columnas
$tituloPagina = $titulo . " - TODOMODA";
include $raiz . "logica/header.php";

$resultadoLista = mysqli_query($con, "SELECT * FROM `$tabla` ORDER BY id");
?>
<div class="container mt-4">
    <h2 class="titulo"><?= htmlspecialchars($titulo) ?></h2>

    <?php if ($esAdmin): ?>
        <div class="card mb-4 border-warning">
            <div class="card-header bg-warning text-dark fw-bold">Modo Administrador: Añadir</div>
            <div class="card-body bg-white">
                <form method="post" action="<?= $raiz ?>logica/admin_accion.php" class="row g-2">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="tabla" value="<?= $tabla ?>">
                    <?php $numeroCampo = 1; foreach ($columnas as $columna => $textoColumna): ?>
                        <div class="col-md">
                            <input type="text" name="campo<?= $numeroCampo++ ?>" class="form-control form-control-sm" placeholder="<?= htmlspecialchars($textoColumna) ?>" required>
                        </div>
                    <?php endforeach; ?>
                    <div class="col-md-2"><button class="btn btn-sm btn-success w-100">Añadir</button></div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover text-center bg-white align-middle">
            <tr>
                <th>ID</th>
                <?php foreach ($columnas as $textoColumna): ?><th><?= htmlspecialchars($textoColumna) ?></th><?php endforeach; ?>
                <?php if ($esAdmin): ?><th>Acciones (Admin)</th><?php endif; ?>
            </tr>
            <?php while ($fila = mysqli_fetch_assoc($resultadoLista)): $id = (int)$fila["id"]; ?>
            <tr>
                <td><?= $id ?></td>
                <?php $numeroCampo = 1; foreach ($columnas as $columna => $textoColumna): ?>
                    <?php if ($esAdmin): ?>
                        <td><input form="f<?= $id ?>" name="campo<?= $numeroCampo++ ?>" value="<?= htmlspecialchars($fila[$columna]) ?>" class="form-control form-control-sm" required></td>
                    <?php elseif ($columna === "hashtag"): ?>
                        <td><span class="etiqueta"><?= htmlspecialchars($fila[$columna]) ?></span></td>
                    <?php else: ?>
                        <td><?= htmlspecialchars($fila[$columna]) ?></td>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($esAdmin): ?>
                    <td>
                        <form method="post" action="<?= $raiz ?>logica/admin_accion.php" id="f<?= $id ?>">
                            <input type="hidden" name="tabla" value="<?= $tabla ?>">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <button name="accion" value="actualizar" class="btn btn-sm btn-warning">Actualizar</button>
                            <button name="accion" value="eliminar" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?');">Eliminar</button>
                        </form>
                    </td>
                <?php endif; ?>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <div class="text-center mt-3">
        <a href="<?= $raiz ?>index.php" class="btn btn-todomoda">&larr; Volver al inicio</a>
    </div>
</div>
<?php include $raiz . "logica/footer.php"; ?>
