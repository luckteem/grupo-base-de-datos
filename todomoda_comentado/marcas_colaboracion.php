<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "requiere_sesion.php";
// $tituloPagina: título de la pestaña
$tituloPagina = "Marcas de Colaboración - TODOMODA";
// include: trae el código de otro archivo
include "header.php";

// mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; ORDER BY ordena; $res: resultado que devolvió una consulta; $con: la conexión con la base de datos
$res = mysqli_query($con, "SELECT id, marca, coleccion FROM marcas_colaboracion ORDER BY id ASC");
// aquí termina PHP y sigue HTML
?>
<?php /* <div>: caja que agrupa contenido */ ?>
<div class="container mt-4">
<?php /* <h2>: título */ ?>
    <h2 class="titulo">Marcas de Colaboración</h2>

<?php /* if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador */ ?>
    <?php if ($esAdmin): ?>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="card mb-4 border-warning">
<?php /* <div>: caja que agrupa contenido */ ?>
            <div class="card-header bg-warning text-dark fw-bold">Modo Administrador: Crear colaboración</div>
<?php /* <div>: caja que agrupa contenido */ ?>
            <div class="card-body bg-white">
<?php /* <form>: formulario que envía datos */ ?>
                <form method="post" action="admin_accion.php" class="row g-2">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                    <input type="hidden" name="accion" value="agregar">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                    <input type="hidden" name="tabla" value="marcas_colaboracion">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                    <input type="hidden" name="volver" value="marcas_colaboracion.php">
<?php /* <div>: caja que agrupa contenido */ ?>
                    <div class="col-md-5">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                        <input type="text" name="marca" class="form-control form-control-sm" placeholder="Marca" required>
<?php /* cierra una etiqueta HTML */ ?>
                    </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                    <div class="col-md-5">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                        <input type="text" name="coleccion" class="form-control form-control-sm" placeholder="Colección" required>
<?php /* cierra una etiqueta HTML */ ?>
                    </div>
<?php /* <div>: caja que agrupa contenido */ ?>
                    <div class="col-md-2">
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
<?php /* <th>: celda título */ ?>
                    <th>Marca</th>
<?php /* <th>: celda título */ ?>
                    <th>Colección</th>
<?php /* <th>: celda título; if: ejecuta solo si la condición es verdadera; endif: termina el if; $esAdmin: verdadero si es administrador */ ?>
                    <?php if ($esAdmin): ?><th>Acciones (Admin)</th><?php endif; ?>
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
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
                        <td><?php echo htmlspecialchars($fila["marca"]); ?></td>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
                        <td><?php echo htmlspecialchars($fila["coleccion"]); ?></td>
<?php /* if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador */ ?>
                        <?php if ($esAdmin): ?>
<?php /* <td>: celda */ ?>
                            <td>
<?php /* <form>: formulario que envía datos */ ?>
                                <form method="post" action="admin_accion.php" class="d-inline-flex gap-1">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                    <input type="hidden" name="accion" value="editar">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                    <input type="hidden" name="tabla" value="marcas_colaboracion">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                    <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                    <input type="hidden" name="volver" value="marcas_colaboracion.php">
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
                                    <input type="text" name="marca" value="<?php echo htmlspecialchars($fila["marca"]); ?>" class="form-control form-control-sm" required>
<?php /* <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
                                    <input type="text" name="coleccion" value="<?php echo htmlspecialchars($fila["coleccion"]); ?>" class="form-control form-control-sm" required>
<?php /* <button>: botón */ ?>
                                    <button type="submit" class="btn btn-sm btn-warning">Actualizar</button>
<?php /* cierra una etiqueta HTML */ ?>
                                </form>
<?php /* <form>: formulario que envía datos */ ?>
                                <form method="post" action="admin_accion.php" class="d-inline" onsubmit="return confirm('¿Eliminar esta colaboración?');">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                    <input type="hidden" name="accion" value="eliminar">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                    <input type="hidden" name="tabla" value="marcas_colaboracion">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; (int) convierte a número entero; $fila: una fila (registro) de la tabla */ ?>
                                    <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                                    <input type="hidden" name="volver" value="marcas_colaboracion.php">
<?php /* <button>: botón */ ?>
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
<?php /* cierra una etiqueta HTML */ ?>
                                </form>
<?php /* cierra una etiqueta HTML */ ?>
                            </td>
<?php /* endif: termina el if */ ?>
                        <?php endif; ?>
<?php /* cierra una etiqueta HTML */ ?>
                    </tr>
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
        <a href="index.php" class="btn btn-todomoda">&larr; Volver al inicio</a>
<?php /* cierra una etiqueta HTML */ ?>
    </div>
<?php /* cierra una etiqueta HTML */ ?>
</div>
<?php /* include: trae el código de otro archivo */ ?>
<?php include "footer.php"; ?>
