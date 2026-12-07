<?php
// GUÍA DE LECTURA: Este archivo contiene la función reutilizable que construye las páginas de las distintas categorías de productos.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Declara una función reutilizable; el código dentro se ejecuta cuando se la llama.
function mostrarSubcategoria($con, $tabla, $titulo, $imagen, $columnas, $esAdmin = false) {
// Guarda un valor en una variable para utilizarlo más adelante.
    $tituloPagina = $titulo . " - TODOMODA";
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
    include "header.php";

// Guarda un valor en una variable para utilizarlo más adelante.
    $etiquetas = [];
// Envía esta consulta SQL a MySQL usando la conexión disponible.
    $resEtq = mysqli_query($con, "SELECT id, hashtag FROM etiquetas_caracteristicas ORDER BY id ASC");
// Obtiene la siguiente fila del resultado como un arreglo asociativo.
    while ($e = mysqli_fetch_assoc($resEtq)) {
// Guarda un valor en una variable para utilizarlo más adelante.
        $etiquetas[] = $e;
    }

// Guarda un valor en una variable para utilizarlo más adelante.
    $camposSelect = ["t.id", "t.id_etiqueta", "t.precio", "t.stock", "e.hashtag"];
// Recorre los elementos de un arreglo, uno por uno.
    foreach ($columnas as $colCampo => $colTitulo) {
// Guarda un valor en una variable para utilizarlo más adelante.
        $camposSelect[] = "t.`$colCampo`";
    }
// Esta instrucción SQL inserta, modifica, elimina, consulta o ejecuta datos en la base de datos.
    $sql = "SELECT " . implode(", ", $camposSelect) . "
            FROM `$tabla` t
            LEFT JOIN etiquetas_caracteristicas e ON t.id_etiqueta = e.id
            ORDER BY t.id ASC";
// Envía esta consulta SQL a MySQL usando la conexión disponible.
    $res = mysqli_query($con, $sql);
// Aquí termina este bloque PHP y continúa el contenido de la página.
    ?>
    <div class="container mt-4">
        <h2 class="titulo"><?php echo htmlspecialchars($titulo); ?></h2>
        <?php if ($imagen != ""): ?>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
            <p class="text-center"><img src="<?php echo htmlspecialchars($imagen); ?>" class="icono" alt="<?php echo htmlspecialchars($titulo); ?>"></p>
        <?php endif; ?>

        <?php if ($esAdmin): ?>
            <div class="card mb-4 border-warning">
                <div class="card-header bg-warning text-dark fw-bold">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                    Modo Administrador: Crear nuevo producto en <?php echo htmlspecialchars($titulo); ?>
                </div>
                <div class="card-body bg-white">
                    <form method="post" action="admin_accion.php" class="row g-2 align-items-end">
                        <input type="hidden" name="accion" value="agregar">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                        <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tabla); ?>">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                        <input type="hidden" name="volver" value="<?php echo htmlspecialchars($tabla . ".php"); ?>">

                        <?php foreach ($columnas as $colCampo => $colTitulo): ?>
                            <div class="col-md-3">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                <label class="form-label form-label-sm"><?php echo htmlspecialchars($colTitulo); ?></label>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                <input type="text" name="<?php echo htmlspecialchars($colCampo); ?>" class="form-control form-control-sm" required>
                            </div>
                        <?php endforeach; ?>

                        <div class="col-md-2">
                            <label class="form-label form-label-sm">Precio ($)</label>
                            <input type="number" name="precio" min="0" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label form-label-sm">Stock</label>
                            <input type="number" name="stock" min="0" value="10" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label form-label-sm">Etiqueta</label>
                            <select name="id_etiqueta" class="form-select form-select-sm">
                                <option value="">Sin etiqueta</option>
                                <?php foreach ($etiquetas as $etq): ?>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                    <option value="<?php echo (int)$etq["id"]; ?>"><?php echo htmlspecialchars($etq["hashtag"]); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-sm btn-success w-100">Crear</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-striped table-hover text-center bg-white align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <?php foreach ($columnas as $colTitulo): ?>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                            <th><?php echo htmlspecialchars($colTitulo); ?></th>
                        <?php endforeach; ?>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Etiqueta</th>
// Envía contenido desde PHP al HTML que verá el navegador.
                        <th><?php echo $esAdmin ? "Acciones (Admin)" : "Comprar"; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = mysqli_fetch_assoc($res)): ?>
                        <tr>
// Envía contenido desde PHP al HTML que verá el navegador.
                            <td><?php echo (int)$fila["id"]; ?></td>
                            <?php foreach ($columnas as $colCampo => $colTitulo): ?>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                <td><?php echo htmlspecialchars((string)$fila[$colCampo]); ?></td>
                            <?php endforeach; ?>
// Envía contenido desde PHP al HTML que verá el navegador.
                            <td>$<?php echo number_format((int)$fila["precio"], 0, ",", "."); ?></td>
                            <td>
                                <?php if ((int)$fila["stock"] > 0): ?>
                                    <?php echo (int)$fila["stock"]; ?>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Agotado</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($fila["hashtag"])): ?>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                    <span class="etiqueta"><?php echo htmlspecialchars($fila["hashtag"]); ?></span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($esAdmin): ?>
// Envía contenido desde PHP al HTML que verá el navegador.
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo (int)$fila["id"]; ?>">Actualizar</button>
                                    <form method="post" action="admin_accion.php" class="d-inline" onsubmit="return confirm('¿Eliminar este registro de la base de datos?');">
                                        <input type="hidden" name="accion" value="eliminar">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                        <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tabla); ?>">
// Envía contenido desde PHP al HTML que verá el navegador.
                                        <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                        <input type="hidden" name="volver" value="<?php echo htmlspecialchars($tabla . ".php"); ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                    </form>
                                <?php else: ?>
                                    <?php if ((int)$fila["stock"] > 0): ?>
                                        <form method="post" action="carrito_accion.php" class="d-inline-flex gap-1 justify-content-center">
                                            <input type="hidden" name="accion" value="agregar">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                            <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tabla); ?>">
// Envía contenido desde PHP al HTML que verá el navegador.
                                            <input type="hidden" name="id_producto" value="<?php echo (int)$fila["id"]; ?>">
// Envía contenido desde PHP al HTML que verá el navegador.
                                            <input type="number" name="cantidad" value="1" min="1" max="<?php echo (int)$fila["stock"]; ?>" class="form-control form-control-sm" style="width:65px;">
                                            <button type="submit" class="btn btn-sm btn-todomoda">Agregar</button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-secondary" disabled>Sin stock</button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php if ($esAdmin): ?>
// Envía contenido desde PHP al HTML que verá el navegador.
                        <div class="modal fade" id="modalEditar<?php echo (int)$fila["id"]; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content text-start">
                                    <form method="post" action="admin_accion.php">
                                        <div class="modal-header">
// Envía contenido desde PHP al HTML que verá el navegador.
                                            <h5 class="modal-title">Actualizar producto #<?php echo (int)$fila["id"]; ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="accion" value="editar">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                            <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tabla); ?>">
// Envía contenido desde PHP al HTML que verá el navegador.
                                            <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                            <input type="hidden" name="volver" value="<?php echo htmlspecialchars($tabla . ".php"); ?>">

                                            <?php foreach ($columnas as $colCampo => $colTitulo): ?>
                                                <div class="mb-2">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                                    <label class="form-label"><?php echo htmlspecialchars($colTitulo); ?></label>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                                    <input type="text" name="<?php echo htmlspecialchars($colCampo); ?>" value="<?php echo htmlspecialchars((string)$fila[$colCampo]); ?>" class="form-control" required>
                                                </div>
                                            <?php endforeach; ?>

                                            <div class="mb-2">
                                                <label class="form-label">Precio ($)</label>
// Envía contenido desde PHP al HTML que verá el navegador.
                                                <input type="number" name="precio" value="<?php echo (int)$fila["precio"]; ?>" min="0" class="form-control" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label">Stock</label>
// Envía contenido desde PHP al HTML que verá el navegador.
                                                <input type="number" name="stock" value="<?php echo (int)$fila["stock"]; ?>" min="0" class="form-control" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label">Etiqueta</label>
                                                <select name="id_etiqueta" class="form-select">
                                                    <option value="">Sin etiqueta</option>
                                                    <?php foreach ($etiquetas as $etq): ?>
// Envía contenido desde PHP al HTML que verá el navegador.
                                                        <option value="<?php echo (int)$etq["id"]; ?>" <?php echo ((int)$fila["id_etiqueta"] === (int)$etq["id"]) ? "selected" : ""; ?>>
                                                            <?php echo htmlspecialchars($etq["hashtag"]); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-3">
            <a href="catalogo_general.php" class="btn btn-todomoda">&larr; Volver al catálogo</a>
            <a href="carrito.php" class="btn btn-primary">Ir al carrito</a>
        </div>
    </div>
    <?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
    include "footer.php";
}
