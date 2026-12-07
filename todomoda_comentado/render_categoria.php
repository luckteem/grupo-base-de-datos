<?php
// aquí empieza el código PHP
// function: define un bloque reutilizable; $con: la conexión con la base de datos; $tabla: nombre de la tabla; $titulo: título; $imagen: ruta de la imagen; $columnas: columnas a mostrar; $esAdmin: verdadero si es administrador
function mostrarSubcategoria($con, $tabla, $titulo, $imagen, $columnas, $esAdmin = false) {
    // $tituloPagina: título de la pestaña; $titulo: título
    $tituloPagina = $titulo . " - TODOMODA";
    // include: trae el código de otro archivo
    include "header.php";

    // $etiquetas: lista de etiquetas
    $etiquetas = [];
    // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; ORDER BY ordena; $resEtq: resultado que devolvió una consulta; $con: la conexión con la base de datos
    $resEtq = mysqli_query($con, "SELECT id, hashtag FROM etiquetas_caracteristicas ORDER BY id ASC");
    // mysqli_fetch_assoc(): toma una fila, con los nombres de columna; while: repite mientras se cumpla la condición; $e: una etiqueta leída; $resEtq: resultado que devolvió una consulta
    while ($e = mysqli_fetch_assoc($resEtq)) {
        // $etiquetas: lista de etiquetas; $e: una etiqueta leída
        $etiquetas[] = $e;
    // cierra el bloque o la lista abierta arriba
    }

    // $camposSelect: lista de columnas a consultar
    $camposSelect = ["t.id", "t.id_etiqueta", "t.precio", "t.stock", "e.hashtag"];
    // foreach: repite una vez por cada elemento; $columnas: columnas a mostrar; $colCampo: nombre de una columna; $colTitulo: título visible de la columna
    foreach ($columnas as $colCampo => $colTitulo) {
        // $camposSelect: lista de columnas a consultar; $colCampo: nombre de una columna
        $camposSelect[] = "t.`$colCampo`";
    // cierra el bloque o la lista abierta arriba
    }
    // implode(): une una lista en un texto; SELECT lee datos; $sql: texto de la consulta SQL; $camposSelect: lista de columnas a consultar
    $sql = "SELECT " . implode(", ", $camposSelect) . "
            FROM `$tabla` t
            LEFT JOIN etiquetas_caracteristicas e ON t.id_etiqueta = e.id
            ORDER BY t.id ASC";
    // mysqli_query(): envía una consulta a la base; $res: resultado que devolvió una consulta; $con: la conexión con la base de datos; $sql: texto de la consulta SQL
    $res = mysqli_query($con, $sql);
    // aquí termina PHP y sigue HTML
    ?>
<?php /* <div>: caja que agrupa contenido */ ?>
    <div class="container mt-4">
<?php /* <h2>: título; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $titulo: título */ ?>
        <h2 class="titulo"><?php echo htmlspecialchars($titulo); ?></h2>
<?php /* if: ejecuta solo si la condición es verdadera; $imagen: ruta de la imagen */ ?>
        <?php if ($imagen != ""): ?>
<?php /* <p>: párrafo; <img>: imagen; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $imagen: ruta de la imagen; $titulo: título */ ?>
            <p class="text-center"><img src="<?php echo htmlspecialchars($imagen); ?>" class="icono" alt="<?php echo htmlspecialchars($titulo); ?>"></p>
<?php /* endif: termina el if */ ?>
        <?php endif; ?>

<?php /* if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador */ ?>
        <?php if ($esAdmin): ?>
<?php /* <div>: caja que agrupa contenido */ ?>
            <div class="card mb-4 border-warning">
<?php /* <div>: caja que agrupa contenido */ ?>
                <div class="card-header bg-warning text-dark fw-bold">
<?php /* htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $titulo: título */ ?>
                    Modo Administrador: Crear nuevo producto en <?php echo htmlspecialchars($titulo); ?>
<?php /* cierra una etiqueta HTML */ ?>
                </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                <div class="card-body bg-white">
<?php /* <form>: formulario que envía datos */ ?>
                    <form method="post" action="admin_accion.php" class="row g-2 align-items-end">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                        <input type="hidden" name="accion" value="agregar">
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $tabla: nombre de la tabla */ ?>
                        <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tabla); ?>">
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $tabla: nombre de la tabla */ ?>
                        <input type="hidden" name="volver" value="<?php echo htmlspecialchars($tabla . ".php"); ?>">

<?php /* foreach: repite una vez por cada elemento; $columnas: columnas a mostrar; $colCampo: nombre de una columna; $colTitulo: título visible de la columna */ ?>
                        <?php foreach ($columnas as $colCampo => $colTitulo): ?>
<?php /* <div>: caja que agrupa contenido */ ?>
                            <div class="col-md-3">
<?php /* <label>: nombre de un campo; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $colTitulo: título visible de la columna */ ?>
                                <label class="form-label form-label-sm"><?php echo htmlspecialchars($colTitulo); ?></label>
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $colCampo: nombre de una columna */ ?>
                                <input type="text" name="<?php echo htmlspecialchars($colCampo); ?>" class="form-control form-control-sm" required>
<?php /* cierra una etiqueta HTML */ ?>
                            </div>
<?php /* endforeach: termina el foreach */ ?>
                        <?php endforeach; ?>

<?php /* <div>: caja que agrupa contenido */ ?>
                        <div class="col-md-2">
<?php /* <label>: nombre de un campo */ ?>
                            <label class="form-label form-label-sm">Precio ($)</label>
<?php /* <input>: campo de entrada o dato oculto */ ?>
                            <input type="number" name="precio" min="0" class="form-control form-control-sm" required>
<?php /* cierra una etiqueta HTML */ ?>
                        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                        <div class="col-md-2">
<?php /* <label>: nombre de un campo */ ?>
                            <label class="form-label form-label-sm">Stock</label>
<?php /* <input>: campo de entrada o dato oculto */ ?>
                            <input type="number" name="stock" min="0" value="10" class="form-control form-control-sm" required>
<?php /* cierra una etiqueta HTML */ ?>
                        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                        <div class="col-md-2">
<?php /* <label>: nombre de un campo */ ?>
                            <label class="form-label form-label-sm">Etiqueta</label>
<?php /* <select>: lista desplegable */ ?>
                            <select name="id_etiqueta" class="form-select form-select-sm">
<?php /* <option>: opción de la lista */ ?>
                                <option value="">Sin etiqueta</option>
<?php /* foreach: repite una vez por cada elemento; $etiquetas: lista de etiquetas; $etq: número (id) de etiqueta */ ?>
                                <?php foreach ($etiquetas as $etq): ?>
<?php /* <option>: opción de la lista; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; (int) convierte a número entero; $etq: número (id) de etiqueta */ ?>
                                    <option value="<?php echo (int)$etq["id"]; ?>"><?php echo htmlspecialchars($etq["hashtag"]); ?></option>
<?php /* endforeach: termina el foreach */ ?>
                                <?php endforeach; ?>
<?php /* cierra una etiqueta HTML */ ?>
                            </select>
<?php /* cierra una etiqueta HTML */ ?>
                        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                        <div class="col-md-1">
<?php /* <button>: botón */ ?>
                            <button type="submit" class="btn btn-sm btn-success w-100">Crear</button>
<?php /* cierra una etiqueta HTML */ ?>
                        </div>
<?php /* cierra una etiqueta HTML */ ?>
                    </form>
<?php /* cierra una etiqueta HTML */ ?>
                </div>
<?php /* cierra una etiqueta HTML */ ?>
            </div>
<?php /* endif: termina el if */ ?>
        <?php endif; ?>

<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="table-responsive">
<?php /* <table>: tabla */ ?>
            <table class="table table-striped table-hover text-center bg-white align-middle">
<?php /* <thead>: encabezado de tabla */ ?>
                <thead>
<?php /* <tr>: fila */ ?>
                    <tr>
<?php /* <th>: celda título */ ?>
                        <th>ID</th>
<?php /* foreach: repite una vez por cada elemento; $columnas: columnas a mostrar; $colTitulo: título visible de la columna */ ?>
                        <?php foreach ($columnas as $colTitulo): ?>
<?php /* <th>: celda título; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $colTitulo: título visible de la columna */ ?>
                            <th><?php echo htmlspecialchars($colTitulo); ?></th>
<?php /* endforeach: termina el foreach */ ?>
                        <?php endforeach; ?>
<?php /* <th>: celda título */ ?>
                        <th>Precio</th>
<?php /* <th>: celda título */ ?>
                        <th>Stock</th>
<?php /* <th>: celda título */ ?>
                        <th>Etiqueta</th>
<?php /* <th>: celda título; echo: escribe en la página; $esAdmin: verdadero si es administrador */ ?>
                        <th><?php echo $esAdmin ? "Acciones (Admin)" : "Comprar"; ?></th>
<?php /* cierra una etiqueta HTML */ ?>
                    </tr>
<?php /* cierra una etiqueta HTML */ ?>
                </thead>
<?php /* <tbody>: cuerpo de tabla */ ?>
                <tbody>
<?php /* mysqli_fetch_assoc(): toma una fila, con los nombres de columna; while: repite mientras se cumpla la condición; $fila: una fila (registro) de la tabla; $res: resultado que devolvió una consulta */ ?>
                    <?php while ($fila = mysqli_fetch_assoc($res)): ?>
<?php /* <tr>: fila */ ?>
                        <tr>
<?php /* <td>: celda; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                            <td><?php echo (int)$fila["id"]; ?></td>
<?php /* foreach: repite una vez por cada elemento; $columnas: columnas a mostrar; $colCampo: nombre de una columna; $colTitulo: título visible de la columna */ ?>
                            <?php foreach ($columnas as $colCampo => $colTitulo): ?>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla; $colCampo: nombre de una columna */ ?>
                                <td><?php echo htmlspecialchars((string)$fila[$colCampo]); ?></td>
<?php /* endforeach: termina el foreach */ ?>
                            <?php endforeach; ?>
<?php /* <td>: celda; echo: escribe en la página; number_format(): pone puntos de miles; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                            <td>$<?php echo number_format((int)$fila["precio"], 0, ",", "."); ?></td>
<?php /* <td>: celda */ ?>
                            <td>
<?php /* if: ejecuta solo si la condición es verdadera; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                <?php if ((int)$fila["stock"] > 0): ?>
<?php /* echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                    <?php echo (int)$fila["stock"]; ?>
<?php /* else: lo que se hace si no se cumplió */ ?>
                                <?php else: ?>
<?php /* <span>: trozo de texto */ ?>
                                    <span class="badge bg-secondary">Agotado</span>
<?php /* endif: termina el if */ ?>
                                <?php endif; ?>
<?php /* cierra una etiqueta HTML */ ?>
                            </td>
<?php /* <td>: celda */ ?>
                            <td>
<?php /* empty(): revisa si está vacío; if: ejecuta solo si la condición es verdadera; $fila: una fila (registro) de la tabla */ ?>
                                <?php if (!empty($fila["hashtag"])): ?>
<?php /* <span>: trozo de texto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
                                    <span class="etiqueta"><?php echo htmlspecialchars($fila["hashtag"]); ?></span>
<?php /* else: lo que se hace si no se cumplió */ ?>
                                <?php else: ?>
<?php /* texto o continuación del HTML */ ?>
                                    -
<?php /* endif: termina el if */ ?>
                                <?php endif; ?>
<?php /* cierra una etiqueta HTML */ ?>
                            </td>
<?php /* <td>: celda */ ?>
                            <td>
<?php /* if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador */ ?>
                                <?php if ($esAdmin): ?>
<?php /* <button>: botón; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo (int)$fila["id"]; ?>">Actualizar</button>
<?php /* <form>: formulario que envía datos */ ?>
                                    <form method="post" action="admin_accion.php" class="d-inline" onsubmit="return confirm('¿Eliminar este registro de la base de datos?');">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                        <input type="hidden" name="accion" value="eliminar">
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $tabla: nombre de la tabla */ ?>
                                        <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tabla); ?>">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                        <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $tabla: nombre de la tabla */ ?>
                                        <input type="hidden" name="volver" value="<?php echo htmlspecialchars($tabla . ".php"); ?>">
<?php /* <button>: botón */ ?>
                                        <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
<?php /* cierra una etiqueta HTML */ ?>
                                    </form>
<?php /* else: lo que se hace si no se cumplió */ ?>
                                <?php else: ?>
<?php /* if: ejecuta solo si la condición es verdadera; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                    <?php if ((int)$fila["stock"] > 0): ?>
<?php /* <form>: formulario que envía datos */ ?>
                                        <form method="post" action="carrito_accion.php" class="d-inline-flex gap-1 justify-content-center">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                            <input type="hidden" name="accion" value="agregar">
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $tabla: nombre de la tabla */ ?>
                                            <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tabla); ?>">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                            <input type="hidden" name="id_producto" value="<?php echo (int)$fila["id"]; ?>">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                            <input type="number" name="cantidad" value="1" min="1" max="<?php echo (int)$fila["stock"]; ?>" class="form-control form-control-sm" style="width:65px;">
<?php /* <button>: botón */ ?>
                                            <button type="submit" class="btn btn-sm btn-todomoda">Agregar</button>
<?php /* cierra una etiqueta HTML */ ?>
                                        </form>
<?php /* else: lo que se hace si no se cumplió */ ?>
                                    <?php else: ?>
<?php /* <button>: botón */ ?>
                                        <button class="btn btn-sm btn-secondary" disabled>Sin stock</button>
<?php /* endif: termina el if */ ?>
                                    <?php endif; ?>
<?php /* endif: termina el if */ ?>
                                <?php endif; ?>
<?php /* cierra una etiqueta HTML */ ?>
                            </td>
<?php /* cierra una etiqueta HTML */ ?>
                        </tr>

<?php /* if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador */ ?>
                        <?php if ($esAdmin): ?>
<?php /* <div>: caja que agrupa contenido; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                        <div class="modal fade" id="modalEditar<?php echo (int)$fila["id"]; ?>" tabindex="-1">
<?php /* <div>: caja que agrupa contenido */ ?>
                            <div class="modal-dialog">
<?php /* <div>: caja que agrupa contenido */ ?>
                                <div class="modal-content text-start">
<?php /* <form>: formulario que envía datos */ ?>
                                    <form method="post" action="admin_accion.php">
<?php /* <div>: caja que agrupa contenido */ ?>
                                        <div class="modal-header">
<?php /* <h5>: subtítulo; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                            <h5 class="modal-title">Actualizar producto #<?php echo (int)$fila["id"]; ?></h5>
<?php /* <button>: botón */ ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
<?php /* cierra una etiqueta HTML */ ?>
                                        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                                        <div class="modal-body">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                            <input type="hidden" name="accion" value="editar">
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $tabla: nombre de la tabla */ ?>
                                            <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tabla); ?>">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                            <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $tabla: nombre de la tabla */ ?>
                                            <input type="hidden" name="volver" value="<?php echo htmlspecialchars($tabla . ".php"); ?>">

<?php /* foreach: repite una vez por cada elemento; $columnas: columnas a mostrar; $colCampo: nombre de una columna; $colTitulo: título visible de la columna */ ?>
                                            <?php foreach ($columnas as $colCampo => $colTitulo): ?>
<?php /* <div>: caja que agrupa contenido */ ?>
                                                <div class="mb-2">
<?php /* <label>: nombre de un campo; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $colTitulo: título visible de la columna */ ?>
                                                    <label class="form-label"><?php echo htmlspecialchars($colTitulo); ?></label>
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $colCampo: nombre de una columna; $fila: una fila (registro) de la tabla */ ?>
                                                    <input type="text" name="<?php echo htmlspecialchars($colCampo); ?>" value="<?php echo htmlspecialchars((string)$fila[$colCampo]); ?>" class="form-control" required>
<?php /* cierra una etiqueta HTML */ ?>
                                                </div>
<?php /* endforeach: termina el foreach */ ?>
                                            <?php endforeach; ?>

<?php /* <div>: caja que agrupa contenido */ ?>
                                            <div class="mb-2">
<?php /* <label>: nombre de un campo */ ?>
                                                <label class="form-label">Precio ($)</label>
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                                <input type="number" name="precio" value="<?php echo (int)$fila["precio"]; ?>" min="0" class="form-control" required>
<?php /* cierra una etiqueta HTML */ ?>
                                            </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                                            <div class="mb-2">
<?php /* <label>: nombre de un campo */ ?>
                                                <label class="form-label">Stock</label>
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                                <input type="number" name="stock" value="<?php echo (int)$fila["stock"]; ?>" min="0" class="form-control" required>
<?php /* cierra una etiqueta HTML */ ?>
                                            </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                                            <div class="mb-2">
<?php /* <label>: nombre de un campo */ ?>
                                                <label class="form-label">Etiqueta</label>
<?php /* <select>: lista desplegable */ ?>
                                                <select name="id_etiqueta" class="form-select">
<?php /* <option>: opción de la lista */ ?>
                                                    <option value="">Sin etiqueta</option>
<?php /* foreach: repite una vez por cada elemento; $etiquetas: lista de etiquetas; $etq: número (id) de etiqueta */ ?>
                                                    <?php foreach ($etiquetas as $etq): ?>
<?php /* <option>: opción de la lista; echo: escribe en la página; === compara valor y tipo; (int) convierte a número entero; $etq: número (id) de etiqueta; $fila: una fila (registro) de la tabla */ ?>
                                                        <option value="<?php echo (int)$etq["id"]; ?>" <?php echo ((int)$fila["id_etiqueta"] === (int)$etq["id"]) ? "selected" : ""; ?>>
<?php /* htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $etq: número (id) de etiqueta */ ?>
                                                            <?php echo htmlspecialchars($etq["hashtag"]); ?>
<?php /* cierra una etiqueta HTML */ ?>
                                                        </option>
<?php /* endforeach: termina el foreach */ ?>
                                                    <?php endforeach; ?>
<?php /* cierra una etiqueta HTML */ ?>
                                                </select>
<?php /* cierra una etiqueta HTML */ ?>
                                            </div>
<?php /* cierra una etiqueta HTML */ ?>
                                        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                                        <div class="modal-footer">
<?php /* <button>: botón */ ?>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
<?php /* <button>: botón */ ?>
                                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
<?php /* cierra una etiqueta HTML */ ?>
                                        </div>
<?php /* cierra una etiqueta HTML */ ?>
                                    </form>
<?php /* cierra una etiqueta HTML */ ?>
                                </div>
<?php /* cierra una etiqueta HTML */ ?>
                            </div>
<?php /* cierra una etiqueta HTML */ ?>
                        </div>
<?php /* endif: termina el if */ ?>
                        <?php endif; ?>
<?php /* endwhile: termina el while */ ?>
                    <?php endwhile; ?>
<?php /* cierra una etiqueta HTML */ ?>
                </tbody>
<?php /* cierra una etiqueta HTML */ ?>
            </table>
<?php /* cierra una etiqueta HTML */ ?>
        </div>

<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="text-center mt-3">
<?php /* <a>: enlace */ ?>
            <a href="catalogo_general.php" class="btn btn-todomoda">&larr; Volver al catálogo</a>
<?php /* <a>: enlace */ ?>
            <a href="carrito.php" class="btn btn-primary">Ir al carrito</a>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* cierra una etiqueta HTML */ ?>
    </div>
    <?php
// aquí empieza el código PHP
    // include: trae el código de otro archivo
    include "footer.php";
// cierra el bloque o la lista abierta arriba
}
