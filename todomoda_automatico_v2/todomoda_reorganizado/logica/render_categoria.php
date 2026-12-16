<?php
// Dibuja una categoría de productos. Antes la página define:
// $tabla, $titulo, $imagen, $columnas y $claseTabla
$tituloPagina = $titulo . " - TODOMODA";
include $raiz . "logica/header.php";

$etiquetas = [];
$resultadoEtiquetas = mysqli_query($con, "SELECT id, hashtag FROM etiquetas_caracteristicas ORDER BY id");
while ($etiqueta = mysqli_fetch_assoc($resultadoEtiquetas)) {
    $etiquetas[$etiqueta["id"]] = $etiqueta["hashtag"];
}
$resultadoProductos = mysqli_query($con, "SELECT * FROM `$tabla` ORDER BY id");
?>
<div class="container mt-4">
    <h2 class="titulo"><?= htmlspecialchars($titulo) ?></h2>
    <p class="text-center"><img src="<?= $raiz . htmlspecialchars($imagen) ?>" class="icono" alt="<?= htmlspecialchars($titulo) ?>"></p>

    <?php if ($esAdmin): ?>
    <form method="post" action="<?= $raiz ?>logica/admin_accion.php" class="card p-3 mb-3">
        <input type="hidden" name="accion" value="agregar">
        <input type="hidden" name="tabla" value="<?= $tabla ?>">
        <?php $numeroCampo = 1; foreach ($columnas as $columna => $textoColumna): ?>
            <input name="campo<?= $numeroCampo++ ?>" placeholder="<?= htmlspecialchars($textoColumna) ?>" class="form-control mb-1" required>
        <?php endforeach; ?>
        <input type="number" name="precio" min="0" placeholder="Precio" class="form-control mb-1" required>
        <input type="number" name="stock" min="0" placeholder="Stock" class="form-control mb-1" required>
        <select name="id_etiqueta" class="form-select mb-1">
            <option value="0">Sin etiqueta</option>
            <?php foreach ($etiquetas as $idEtiqueta => $hashtag): ?>
                <option value="<?= $idEtiqueta ?>"><?= htmlspecialchars($hashtag) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-success">Añadir</button>
    </form>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table <?= $claseTabla ?> text-center align-middle">
            <tr>
                <th>ID</th>
                <?php foreach ($columnas as $textoColumna): ?><th><?= htmlspecialchars($textoColumna) ?></th><?php endforeach; ?>
                <th>Precio</th><th>Stock</th><th>Etiqueta</th><th>Acción</th>
            </tr>
            <?php while ($fila = mysqli_fetch_assoc($resultadoProductos)): $id = (int)$fila["id"]; ?>
            <tr>
                <td><?= $id ?></td>
                <?php if ($esAdmin): ?>
                    <?php $numeroCampo = 1; foreach ($columnas as $columna => $textoColumna): ?>
                        <td><input form="f<?= $id ?>" name="campo<?= $numeroCampo++ ?>" value="<?= htmlspecialchars((string)$fila[$columna]) ?>" class="form-control form-control-sm" required></td>
                    <?php endforeach; ?>
                    <td><input form="f<?= $id ?>" type="number" min="0" name="precio" value="<?= (int)$fila["precio"] ?>" class="form-control form-control-sm"></td>
                    <td><input form="f<?= $id ?>" type="number" min="0" name="stock" value="<?= (int)$fila["stock"] ?>" class="form-control form-control-sm"></td>
                    <td>
                        <select form="f<?= $id ?>" name="id_etiqueta" class="form-select form-select-sm">
                            <option value="0">Sin etiqueta</option>
                            <?php foreach ($etiquetas as $idEtiqueta => $hashtag): ?>
                                <option value="<?= $idEtiqueta ?>" <?= ($idEtiqueta == $fila["id_etiqueta"]) ? "selected" : "" ?>><?= htmlspecialchars($hashtag) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <form method="post" action="<?= $raiz ?>logica/admin_accion.php" id="f<?= $id ?>">
                            <input type="hidden" name="tabla" value="<?= $tabla ?>">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <button name="accion" value="actualizar" class="btn btn-sm btn-warning">Actualizar</button>
                            <button name="accion" value="eliminar" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?');">Eliminar</button>
                        </form>
                    </td>
                <?php else: ?>
                    <?php foreach ($columnas as $columna => $textoColumna): ?>
                        <td><?= htmlspecialchars((string)$fila[$columna]) ?></td>
                    <?php endforeach; ?>
                    <td>$<?= (int)$fila["precio"] ?></td>
                    <td><?= (int)$fila["stock"] ?></td>
                    <td><?= htmlspecialchars($etiquetas[$fila["id_etiqueta"]] ?? "-") ?></td>
                    <td>
                        <?php if ((int)$fila["stock"] > 0): ?>
                            <form method="post" action="<?= $raiz ?>logica/carrito_accion.php">
                                <input type="hidden" name="accion" value="agregar">
                                <input type="hidden" name="tabla" value="<?= $tabla ?>">
                                <input type="hidden" name="id_producto" value="<?= $id ?>">
                                <input type="number" name="cantidad" value="1" min="1" max="<?= (int)$fila["stock"] ?>">
                                <button class="btn btn-sm btn-todomoda">Agregar</button>
                            </form>
                        <?php else: ?>Agotado<?php endif; ?>
                    </td>
                <?php endif; ?>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <a href="<?= $raiz ?>catalogo_general.php" class="btn btn-todomoda">Volver al catálogo</a>
</div>
<?php include $raiz . "logica/footer.php"; ?>
