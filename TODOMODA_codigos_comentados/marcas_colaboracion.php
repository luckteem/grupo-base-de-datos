<?php
// GUÍA DE LECTURA: Este archivo muestra las marcas y colecciones y permite su administración.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "requiere_sesion.php";
// Guarda un valor en una variable para utilizarlo más adelante.
$tituloPagina = "Marcas de Colaboración - TODOMODA";
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "header.php";

// Envía esta consulta SQL a MySQL usando la conexión disponible.
$res = mysqli_query($con, "SELECT id, marca, coleccion FROM marcas_colaboracion ORDER BY id ASC");
// Aquí termina este bloque PHP y continúa el contenido de la página.
?>
<div class="container mt-4">
    <h2 class="titulo">Marcas de Colaboración</h2>

    <?php if ($esAdmin): ?>
        <div class="card mb-4 border-warning">
            <div class="card-header bg-warning text-dark fw-bold">Modo Administrador: Crear colaboración</div>
            <div class="card-body bg-white">
                <form method="post" action="admin_accion.php" class="row g-2">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="tabla" value="marcas_colaboracion">
                    <input type="hidden" name="volver" value="marcas_colaboracion.php">
                    <div class="col-md-5">
                        <input type="text" name="marca" class="form-control form-control-sm" placeholder="Marca" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="coleccion" class="form-control form-control-sm" placeholder="Colección" required>
                    </div>
                    <div class="col-md-2">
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
                    <th>Marca</th>
                    <th>Colección</th>
                    <?php if ($esAdmin): ?><th>Acciones (Admin)</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = mysqli_fetch_assoc($res)): ?>
                    <tr>
// Envía contenido desde PHP al HTML que verá el navegador.
                        <td><?php echo (int)$fila["id"]; ?></td>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                        <td><?php echo htmlspecialchars($fila["marca"]); ?></td>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                        <td><?php echo htmlspecialchars($fila["coleccion"]); ?></td>
                        <?php if ($esAdmin): ?>
                            <td>
                                <form method="post" action="admin_accion.php" class="d-inline-flex gap-1">
                                    <input type="hidden" name="accion" value="editar">
                                    <input type="hidden" name="tabla" value="marcas_colaboracion">
// Envía contenido desde PHP al HTML que verá el navegador.
                                    <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
                                    <input type="hidden" name="volver" value="marcas_colaboracion.php">
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                    <input type="text" name="marca" value="<?php echo htmlspecialchars($fila["marca"]); ?>" class="form-control form-control-sm" required>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
                                    <input type="text" name="coleccion" value="<?php echo htmlspecialchars($fila["coleccion"]); ?>" class="form-control form-control-sm" required>
                                    <button type="submit" class="btn btn-sm btn-warning">Actualizar</button>
                                </form>
                                <form method="post" action="admin_accion.php" class="d-inline" onsubmit="return confirm('¿Eliminar esta colaboración?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="tabla" value="marcas_colaboracion">
// Envía contenido desde PHP al HTML que verá el navegador.
                                    <input type="hidden" name="id" value="<?php echo (int)$fila["id"]; ?>">
                                    <input type="hidden" name="volver" value="marcas_colaboracion.php">
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-todomoda">&larr; Volver al inicio</a>
    </div>
</div>
<?php include "footer.php"; ?>
