<?php
// GUÍA DE LECTURA: Contiene la función reutilizable que consulta y muestra los productos de una categoría, con opciones diferentes para clientes y administradores.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Llama a la función común que genera la pantalla de esta subcategoría.
function mostrarSubcategoria($con, $tabla, $titulo, $imagen, $columnas, $esAdmin = false) {
    // Forma parte de la lógica PHP de este archivo y ejecuta la instrucción indicada.
    global $sesionIniciada, $idCliente, $idCarritoActual, $nombreUsuario;
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $tituloPagina = $titulo . " - TODOMODA";
    // Incluye y ejecuta otro archivo PHP para reutilizar su código.
    include "header.php";

    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $etiquetas = [];
    // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
    $resEtq = mysqli_query($con, "SELECT id, hashtag FROM etiquetas_caracteristicas ORDER BY id ASC");
    // Repite el bloque mientras la condición sea verdadera; aquí suele recorrer filas devueltas por MySQL.
    while ($e = mysqli_fetch_assoc($resEtq)) {
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $etiquetas[$e["id"]] = $e["hashtag"];
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }
    // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
    $productos = mysqli_query($con, "SELECT * FROM `$tabla` ORDER BY id ASC");
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $camposKeys = array_keys($columnas);
    ?>
    <div class="container mt-4">
        <h2 class="titulo"><?= htmlspecialchars($titulo) ?></h2>
        <?php if ($imagen !== ""): ?>
            <p class="text-center"><img src="<?= htmlspecialchars($imagen) ?>" class="icono" alt="<?= htmlspecialchars($titulo) ?>"></p>
        <?php endif; ?>

        <?php if ($esAdmin): ?>
        <form method="post" action="admin_accion.php" class="card p-3 mb-3">
            <input type="hidden" name="accion" value="agregar">
            <input type="hidden" name="tabla" value="<?= htmlspecialchars($tabla) ?>">
            <input type="hidden" name="volver" value="<?= htmlspecialchars($tabla . ".php") ?>">
            <?php $i = 1; foreach ($columnas as $colCampo => $colTitulo): ?>
                <input name="campo<?= $i++ ?>" placeholder="<?= htmlspecialchars($colTitulo) ?>" class="form-control mb-1" required>
            <?php endforeach; ?>
            <input type="number" name="precio" min="0" placeholder="Precio" class="form-control mb-1" required>
            <input type="number" name="stock" min="0" placeholder="Stock" class="form-control mb-1" required>
            <select name="id_etiqueta" class="form-select mb-1">
                <option value="0">Sin etiqueta</option>
                <?php foreach ($etiquetas as $idE => $hashtag): ?>
                    <option value="<?= $idE ?>"><?= htmlspecialchars($hashtag) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-success">Añadir</button>
        </form>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped bg-white text-center align-middle">
                <tr>
                    <th>ID</th>
                    <?php foreach ($columnas as $colTitulo): ?><th><?= htmlspecialchars($colTitulo) ?></th><?php endforeach; ?>
                    <th>Precio</th><th>Stock</th><th>Etiqueta</th><th>Acción</th>
                </tr>
                <?php while ($fila = mysqli_fetch_assoc($productos)): $id = (int)$fila["id"]; ?>
                <tr>
                    <td><?= $id ?></td>
                    <?php if ($esAdmin): ?>
                        <?php $i = 1; foreach ($camposKeys as $colCampo): ?>
                            <td><input form="f<?= $id ?>" name="campo<?= $i++ ?>" value="<?= htmlspecialchars((string)$fila[$colCampo]) ?>" class="form-control form-control-sm" required></td>
                        <?php endforeach; ?>
                        <td><input form="f<?= $id ?>" type="number" min="0" name="precio" value="<?= (int)$fila["precio"] ?>" class="form-control form-control-sm"></td>
                        <td><input form="f<?= $id ?>" type="number" min="0" name="stock" value="<?= (int)$fila["stock"] ?>" class="form-control form-control-sm"></td>
                        <td>
                            <select form="f<?= $id ?>" name="id_etiqueta" class="form-select form-select-sm">
                                <option value="0">Sin etiqueta</option>
                                <?php foreach ($etiquetas as $idE => $hashtag): ?>
                                    <option value="<?= $idE ?>" <?= ($idE == $fila["id_etiqueta"]) ? "selected" : "" ?>><?= htmlspecialchars($hashtag) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <form method="post" action="admin_accion.php" id="f<?= $id ?>">
                                <input type="hidden" name="tabla" value="<?= htmlspecialchars($tabla) ?>">
                                <input type="hidden" name="volver" value="<?= htmlspecialchars($tabla . ".php") ?>">
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <button name="accion" value="actualizar" class="btn btn-sm btn-warning">Actualizar</button>
                                <button name="accion" value="eliminar" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?');">Eliminar</button>
                            </form>
                        </td>
                    <?php else: ?>
                        <?php foreach ($camposKeys as $colCampo): ?>
                            <td><?= htmlspecialchars((string)$fila[$colCampo]) ?></td>
                        <?php endforeach; ?>
                        <td>$<?= (int)$fila["precio"] ?></td>
                        <td><?= (int)$fila["stock"] ?></td>
                        <td><?= htmlspecialchars($etiquetas[$fila["id_etiqueta"]] ?? "-") ?></td>
                        <td>
                            <?php if ((int)$fila["stock"] > 0): ?>
                                <form method="post" action="carrito_accion.php">
                                    <input type="hidden" name="accion" value="agregar">
                                    <input type="hidden" name="tabla" value="<?= htmlspecialchars($tabla) ?>">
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
        <a href="catalogo_general.php" class="btn btn-todomoda">Volver al catálogo</a>
    </div>
    <?php
    // Incluye y ejecuta otro archivo PHP para reutilizar su código.
    include "footer.php";
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}
