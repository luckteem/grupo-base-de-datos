<?php
// Pagina generica: muestra cualquier categoria registrada en catalogo_general.
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";
include $raiz . "logica/limpiar_catalogo.php";

$idCategoria = (int)($_GET["id"] ?? 0);
$stmtCategoria = mysqli_prepare($con, "SELECT id, subcategoria, archivo FROM catalogo_general WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmtCategoria, "i", $idCategoria);
mysqli_stmt_execute($stmtCategoria);
$categoria = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCategoria));

if (!$categoria) {
    http_response_code(404);
    exit("La categoria no existe en el catalogo.");
}

$tabla = preg_replace('/\.php$/i', '', $categoria["archivo"]);
if (!preg_match('/^[a-zA-Z0-9_]+$/', $tabla)) {
    exit("El nombre de la tabla no es valido.");
}

$stmtExiste = mysqli_prepare($con, "SELECT COUNT(*) AS cantidad FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?");
mysqli_stmt_bind_param($stmtExiste, "s", $tabla);
mysqli_stmt_execute($stmtExiste);
$existe = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmtExiste))["cantidad"] > 0;
if (!$existe) {
    // Si borraron la tabla desde phpMyAdmin, también se quita su categoría.
    $borrarCategoria = mysqli_prepare($con, "DELETE FROM catalogo_general WHERE id = ?");
    mysqli_stmt_bind_param($borrarCategoria, "i", $idCategoria);
    mysqli_stmt_execute($borrarCategoria);
    header("Location: ../catalogo_general.php");
    exit;
}

// Las tablas de productos deben tener estos campos comunes.
$columnasNecesarias = ["id", "id_catalogo", "precio", "stock"];
$columnas = [];
$resultadoColumnas = mysqli_query($con, "SHOW COLUMNS FROM `$tabla`");
while ($columna = mysqli_fetch_assoc($resultadoColumnas)) {
    if (preg_match('/^[a-zA-Z0-9_]+$/', $columna["Field"])) {
        $columnas[$columna["Field"]] = $columna;
    }
}
foreach ($columnasNecesarias as $necesaria) {
    if (!isset($columnas[$necesaria])) {
        exit("A la tabla '$tabla' le falta la columna obligatoria '$necesaria'. Revisá la estructura de la tabla.");
    }
}

$camposProducto = [];
foreach ($columnas as $nombre => $detalle) {
    if (!in_array($nombre, ["id", "id_catalogo", "id_etiqueta"], true)) {
        $camposProducto[$nombre] = $detalle;
    }
}

$etiquetas = [];
if (isset($columnas["id_etiqueta"])) {
    $resultadoEtiquetas = mysqli_query($con, "SELECT id, hashtag FROM etiquetas_caracteristicas ORDER BY hashtag");
    while ($filaEtiqueta = mysqli_fetch_assoc($resultadoEtiquetas)) {
        $etiquetas[(int)$filaEtiqueta["id"]] = $filaEtiqueta["hashtag"];
    }
}

$titulo = $categoria["subcategoria"];
$tituloPagina = $titulo . " - TODOMODA";
include $raiz . "logica/header.php";

$stmtProductos = mysqli_prepare($con, "SELECT * FROM `$tabla` WHERE id_catalogo = ? ORDER BY id");
mysqli_stmt_bind_param($stmtProductos, "i", $idCategoria);
mysqli_stmt_execute($stmtProductos);
$resultadoProductos = mysqli_stmt_get_result($stmtProductos);
?>
<div class="container mt-4">
    <h2 class="titulo"><?= htmlspecialchars($titulo) ?></h2>

    <?php if ($esAdmin): ?>
    <div class="card p-3 mb-3">
        <h5>Agregar producto</h5>
        <form method="post" action="<?= $raiz ?>logica/categoria_accion.php" class="row g-2">
            <input type="hidden" name="categoria_id" value="<?= $idCategoria ?>">
            <input type="hidden" name="accion" value="agregar">
            <?php foreach ($camposProducto as $nombre => $detalle): ?>
                <?php if (in_array($nombre, ["precio", "stock"], true)) continue; ?>
                <div class="col-md-4">
                    <label class="form-label"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $nombre))) ?></label>
                    <input class="form-control" name="campos[<?= htmlspecialchars($nombre) ?>]" placeholder="<?= htmlspecialchars(ucfirst(str_replace('_', ' ', $nombre))) ?>" <?= ($detalle["Null"] === "NO" && $detalle["Default"] === null && $nombre !== "precio" && $nombre !== "stock") ? "required" : "" ?>>
                </div>
            <?php endforeach; ?>
            <?php if (isset($columnas["id_etiqueta"])): ?>
                <div class="col-md-4">
                    <label class="form-label">Etiqueta</label>
                    <select name="id_etiqueta" class="form-select">
                        <option value="">Sin etiqueta</option>
                        <?php foreach ($etiquetas as $idEtiqueta => $hashtag): ?>
                            <option value="<?= $idEtiqueta ?>"><?= htmlspecialchars($hashtag) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="col-md-3"><label class="form-label">Precio</label><input type="number" min="0" name="precio" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Stock</label><input type="number" min="0" name="stock" class="form-control" required></div>
            <div class="col-12"><button class="btn btn-todomoda">Agregar producto</button></div>
        </form>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped bg-white text-center align-middle">
            <thead><tr><th>ID</th>
                <?php foreach ($camposProducto as $nombre => $detalle): ?><th><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $nombre))) ?></th><?php endforeach; ?>
                <?php if (isset($columnas["id_etiqueta"])): ?><th>Etiqueta</th><?php endif; ?>
                <?php if ($esAdmin): ?><th>Acciones</th><?php else: ?><th>Comprar</th><?php endif; ?>
            </tr></thead>
            <tbody>
            <?php while ($producto = mysqli_fetch_assoc($resultadoProductos)): $idProducto = (int)$producto["id"]; ?>
                <tr>
                    <td><?= $idProducto ?></td>
                    <?php foreach ($camposProducto as $nombre => $detalle): ?>
                        <td>
                        <?php if ($esAdmin): ?>
                            <input form="producto<?= $idProducto ?>" class="form-control form-control-sm" name="campos[<?= htmlspecialchars($nombre) ?>]" value="<?= htmlspecialchars((string)$producto[$nombre]) ?>">
                        <?php elseif ($nombre === "precio"): ?>
                            $<?= htmlspecialchars((string)$producto[$nombre]) ?>
                        <?php else: ?>
                            <?= htmlspecialchars((string)$producto[$nombre]) ?>
                        <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                    <?php if (isset($columnas["id_etiqueta"])): ?>
                        <td>
                        <?php if ($esAdmin): ?>
                            <select form="producto<?= $idProducto ?>" name="id_etiqueta" class="form-select form-select-sm">
                                <option value="">Sin etiqueta</option>
                                <?php foreach ($etiquetas as $idEtiqueta => $hashtag): ?>
                                    <option value="<?= $idEtiqueta ?>" <?= ((int)$producto["id_etiqueta"] === $idEtiqueta) ? "selected" : "" ?>><?= htmlspecialchars($hashtag) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <?= htmlspecialchars($etiquetas[(int)$producto["id_etiqueta"]] ?? "-") ?>
                        <?php endif; ?>
                        </td>
                    <?php endif; ?>
                    <td>
                    <?php if ($esAdmin): ?>
                        <form id="producto<?= $idProducto ?>" method="post" action="<?= $raiz ?>logica/categoria_accion.php" class="d-inline">
                            <input type="hidden" name="categoria_id" value="<?= $idCategoria ?>">
                            <input type="hidden" name="id" value="<?= $idProducto ?>">
                            <button name="accion" value="actualizar" class="btn btn-sm btn-warning">Guardar</button>
                            <button name="accion" value="eliminar" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este producto?')">Eliminar</button>
                        </form>
                    <?php elseif ((int)$producto["stock"] > 0): ?>
                        <form method="post" action="<?= $raiz ?>logica/carrito_accion.php" class="d-flex gap-1 justify-content-center">
                            <input type="hidden" name="accion" value="agregar">
                            <input type="hidden" name="tabla" value="<?= htmlspecialchars($tabla) ?>">
                            <input type="hidden" name="id_producto" value="<?= $idProducto ?>">
                            <input type="number" name="cantidad" value="1" min="1" max="<?= (int)$producto["stock"] ?>" class="form-control form-control-sm" style="max-width:70px">
                            <button class="btn btn-sm btn-todomoda">Agregar</button>
                        </form>
                    <?php else: ?>Agotado<?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <a href="<?= $raiz ?>catalogo_general.php" class="btn btn-todomoda">Volver al catálogo</a>
</div>
<?php include $raiz . "logica/footer.php"; ?>
