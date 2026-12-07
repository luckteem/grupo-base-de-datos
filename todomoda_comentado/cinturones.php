<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "requiere_sesion.php";

// Solo el administrador puede añadir, actualizar o eliminar
// if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $_SERVER: información del servidor y del pedido
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador
    if (!$esAdmin) {
        // die(): muestra un mensaje y detiene todo
        die("Acceso denegado: solo el administrador.");
    // cierra el bloque o la lista abierta arriba
    }
    // ?? usa lo de la derecha si no existe lo de la izquierda; $accion: qué botón o tarea se pidió; $_POST: datos enviados por un formulario
    $accion = $_POST["accion"] ?? "";
    // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $id: número identificador; $_POST: datos enviados por un formulario
    $id = (int)($_POST["id"] ?? 0);
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; trim(): quita espacios al principio y al final; ?? usa lo de la derecha si no existe lo de la izquierda; $producto: nombre del producto; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario
    $producto = mysqli_real_escape_string($con, trim($_POST["producto"] ?? ""));
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; trim(): quita espacios al principio y al final; ?? usa lo de la derecha si no existe lo de la izquierda; $talle: talle; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario
    $talle = mysqli_real_escape_string($con, trim($_POST["talle"] ?? ""));
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; trim(): quita espacios al principio y al final; ?? usa lo de la derecha si no existe lo de la izquierda; $color: color del producto; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario
    $color = mysqli_real_escape_string($con, trim($_POST["color"] ?? ""));
    // max(): elige el número más grande; ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $precio: precio; $_POST: datos enviados por un formulario
    $precio = max(0, (int)($_POST["precio"] ?? 0));
    // max(): elige el número más grande; ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $stock: unidades disponibles; $_POST: datos enviados por un formulario
    $stock = max(0, (int)($_POST["stock"] ?? 0));
    // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $etq: número (id) de etiqueta; $_POST: datos enviados por un formulario
    $etq = (int)($_POST["id_etiqueta"] ?? 0);
    // $etq: número (id) de etiqueta
    $etq = $etq > 0 ? $etq : "NULL";

    // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $accion: qué botón o tarea se pidió
    if ($accion === "agregar") {
        // mysqli_query(): envía una consulta a la base; INSERT INTO añade un registro; VALUES son los datos a guardar; $con: la conexión con la base de datos; $etq: número (id) de etiqueta; $producto: nombre del producto; $talle: talle; $color: color del producto; $precio: precio; $stock: unidades disponibles
        mysqli_query($con, "INSERT INTO cinturones (id_catalogo, id_etiqueta, producto, talle, color, precio, stock) VALUES (6, $etq, '$producto', '$talle', '$color', $precio, $stock)");
    // cierra el bloque o la lista abierta arriba
    }
    // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $accion: qué botón o tarea se pidió
    if ($accion === "actualizar") {
        // mysqli_query(): envía una consulta a la base; UPDATE modifica registros; WHERE filtra cuáles; SET indica los nuevos valores; $con: la conexión con la base de datos; $etq: número (id) de etiqueta; $producto: nombre del producto; $talle: talle; $color: color del producto; $precio: precio; $stock: unidades disponibles; $id: número identificador
        mysqli_query($con, "UPDATE cinturones SET id_etiqueta = $etq, producto = '$producto', talle = '$talle', color = '$color', precio = $precio, stock = $stock WHERE id = $id");
    // cierra el bloque o la lista abierta arriba
    }
    // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $accion: qué botón o tarea se pidió
    if ($accion === "eliminar") {
        // mysqli_query(): envía una consulta a la base; DELETE borra registros; FROM indica la tabla; WHERE filtra cuáles; $con: la conexión con la base de datos; $id: número identificador
        mysqli_query($con, "DELETE FROM cinturones WHERE id = $id");
    // cierra el bloque o la lista abierta arriba
    }
    // header("Location: ..."): redirige a otra página
    header("Location: cinturones.php");
    // exit: detiene el programa
    exit;
// cierra el bloque o la lista abierta arriba
}

// $etiquetas: lista de etiquetas
$etiquetas = [];
// mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; $resEtq: resultado que devolvió una consulta; $con: la conexión con la base de datos
$resEtq = mysqli_query($con, "SELECT id, hashtag FROM etiquetas_caracteristicas");
// mysqli_fetch_assoc(): toma una fila, con los nombres de columna; while: repite mientras se cumpla la condición; $e: una etiqueta leída; $resEtq: resultado que devolvió una consulta
while ($e = mysqli_fetch_assoc($resEtq)) {
    // $etiquetas: lista de etiquetas; $e: una etiqueta leída
    $etiquetas[$e["id"]] = $e["hashtag"];
// cierra el bloque o la lista abierta arriba
}
// mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; ORDER BY ordena; $productos: todos los productos consultados; $con: la conexión con la base de datos
$productos = mysqli_query($con, "SELECT * FROM cinturones ORDER BY id");

// $tituloPagina: título de la pestaña
$tituloPagina = "Cinturones - TODOMODA";
// include: trae el código de otro archivo
include "header.php";
// aquí termina PHP y sigue HTML
?>
<?php /* <div>: caja que agrupa contenido */ ?>
<div class="container mt-4">
<?php /* <h2>: título */ ?>
  <h2 class="titulo">Cinturones</h2>
<?php /* <p>: párrafo; <img>: imagen */ ?>
  <p class="text-center"><img src="img/Cinturones.png" class="icono" alt="Cinturones"></p>

<?php /* if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador */ ?>
  <?php if ($esAdmin): ?>
<?php /* <form>: formulario que envía datos */ ?>
  <form method="post" class="card p-3 mb-3">
<?php /* <input>: campo de entrada o dato oculto */ ?>
    <input type="hidden" name="accion" value="agregar">
<?php /* <input>: campo de entrada o dato oculto */ ?>
    <input name="producto" placeholder="Producto" class="form-control mb-1" required>
<?php /* <input>: campo de entrada o dato oculto */ ?>
    <input name="talle" placeholder="Talle" class="form-control mb-1" required>
<?php /* <input>: campo de entrada o dato oculto */ ?>
    <input name="color" placeholder="Color" class="form-control mb-1" required>
<?php /* <input>: campo de entrada o dato oculto */ ?>
    <input type="number" name="precio" min="0" placeholder="Precio" class="form-control mb-1" required>
<?php /* <input>: campo de entrada o dato oculto */ ?>
    <input type="number" name="stock" min="0" placeholder="Stock" class="form-control mb-1" required>
<?php /* <select>: lista desplegable */ ?>
    <select name="id_etiqueta" class="form-select mb-1">
<?php /* <option>: opción de la lista */ ?>
      <option value="">Sin etiqueta</option>
<?php /* foreach: repite una vez por cada elemento; $etiquetas: lista de etiquetas; $idE: número (id) de etiqueta; $hashtag: texto de la etiqueta */ ?>
      <?php foreach ($etiquetas as $idE => $hashtag): ?>
<?php /* <option>: opción de la lista; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $idE: número (id) de etiqueta; $hashtag: texto de la etiqueta */ ?>
        <option value="<?php echo $idE; ?>"><?php echo htmlspecialchars($hashtag); ?></option>
<?php /* endforeach: termina el foreach */ ?>
      <?php endforeach; ?>
<?php /* cierra una etiqueta HTML */ ?>
    </select>
<?php /* <button>: botón */ ?>
    <button class="btn btn-success">Añadir</button>
<?php /* cierra una etiqueta HTML */ ?>
  </form>
<?php /* endif: termina el if */ ?>
  <?php endif; ?>

<?php /* <div>: caja que agrupa contenido */ ?>
  <div class="table-responsive">
<?php /* <table>: tabla */ ?>
    <table class="table table-striped bg-white text-center align-middle">
<?php /* <tr>: fila; <th>: celda título */ ?>
      <tr><th>ID</th><th>Producto</th><th>Talle</th><th>Color</th><th>Precio</th><th>Stock</th><th>Etiqueta</th><th>Acción</th></tr>
<?php /* mysqli_fetch_assoc(): toma una fila, con los nombres de columna; while: repite mientras se cumpla la condición; (int) convierte a número entero; $fila: una fila (registro) de la tabla; $productos: todos los productos consultados; $id: número identificador */ ?>
      <?php while ($fila = mysqli_fetch_assoc($productos)): $id = (int)$fila["id"]; ?>
<?php /* <tr>: fila */ ?>
        <tr>
<?php /* <td>: celda; echo: escribe en la página; $id: número identificador */ ?>
          <td><?php echo $id; ?></td>
<?php /* if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador */ ?>
          <?php if ($esAdmin): ?>
<?php /* <td>: celda; <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $id: número identificador; $fila: una fila (registro) de la tabla */ ?>
            <td><input form="f<?php echo $id; ?>" name="producto" value="<?php echo htmlspecialchars($fila["producto"]); ?>" class="form-control form-control-sm" required></td>
<?php /* <td>: celda; <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $id: número identificador; $fila: una fila (registro) de la tabla */ ?>
            <td><input form="f<?php echo $id; ?>" name="talle" value="<?php echo htmlspecialchars($fila["talle"]); ?>" class="form-control form-control-sm" required></td>
<?php /* <td>: celda; <input>: campo de entrada o dato oculto; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $id: número identificador; $fila: una fila (registro) de la tabla */ ?>
            <td><input form="f<?php echo $id; ?>" name="color" value="<?php echo htmlspecialchars($fila["color"]); ?>" class="form-control form-control-sm" required></td>
<?php /* <td>: celda; <input>: campo de entrada o dato oculto; echo: escribe en la página; $id: número identificador; $fila: una fila (registro) de la tabla */ ?>
            <td><input form="f<?php echo $id; ?>" type="number" min="0" name="precio" value="<?php echo $fila["precio"]; ?>" class="form-control form-control-sm"></td>
<?php /* <td>: celda; <input>: campo de entrada o dato oculto; echo: escribe en la página; $id: número identificador; $fila: una fila (registro) de la tabla */ ?>
            <td><input form="f<?php echo $id; ?>" type="number" min="0" name="stock" value="<?php echo $fila["stock"]; ?>" class="form-control form-control-sm"></td>
<?php /* <td>: celda */ ?>
            <td>
<?php /* <select>: lista desplegable; echo: escribe en la página; $id: número identificador */ ?>
              <select form="f<?php echo $id; ?>" name="id_etiqueta" class="form-select form-select-sm">
<?php /* <option>: opción de la lista */ ?>
                <option value="">Sin etiqueta</option>
<?php /* foreach: repite una vez por cada elemento; $etiquetas: lista de etiquetas; $idE: número (id) de etiqueta; $hashtag: texto de la etiqueta */ ?>
                <?php foreach ($etiquetas as $idE => $hashtag): ?>
<?php /* <option>: opción de la lista; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; if: ejecuta solo si la condición es verdadera; $idE: número (id) de etiqueta; $fila: una fila (registro) de la tabla; $hashtag: texto de la etiqueta */ ?>
                  <option value="<?php echo $idE; ?>" <?php if ($idE == $fila["id_etiqueta"]) echo "selected"; ?>><?php echo htmlspecialchars($hashtag); ?></option>
<?php /* endforeach: termina el foreach */ ?>
                <?php endforeach; ?>
<?php /* cierra una etiqueta HTML */ ?>
              </select>
<?php /* cierra una etiqueta HTML */ ?>
            </td>
<?php /* <td>: celda */ ?>
            <td>
<?php /* <form>: formulario que envía datos; echo: escribe en la página; $id: número identificador */ ?>
              <form method="post" id="f<?php echo $id; ?>">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; $id: número identificador */ ?>
                <input type="hidden" name="id" value="<?php echo $id; ?>">
<?php /* <button>: botón */ ?>
                <button name="accion" value="actualizar" class="btn btn-sm btn-warning">Actualizar</button>
<?php /* <button>: botón */ ?>
                <button name="accion" value="eliminar" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?');">Eliminar</button>
<?php /* cierra una etiqueta HTML */ ?>
              </form>
<?php /* cierra una etiqueta HTML */ ?>
            </td>
<?php /* else: lo que se hace si no se cumplió */ ?>
          <?php else: ?>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
            <td><?php echo htmlspecialchars($fila["producto"]); ?></td>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
            <td><?php echo htmlspecialchars($fila["talle"]); ?></td>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
            <td><?php echo htmlspecialchars($fila["color"]); ?></td>
<?php /* <td>: celda; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
            <td>$<?php echo $fila["precio"]; ?></td>
<?php /* <td>: celda; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
            <td><?php echo $fila["stock"]; ?></td>
<?php /* <td>: celda; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; ?? usa lo de la derecha si no existe lo de la izquierda; $etiquetas: lista de etiquetas; $fila: una fila (registro) de la tabla */ ?>
            <td><?php echo htmlspecialchars($etiquetas[$fila["id_etiqueta"]] ?? "-"); ?></td>
<?php /* <td>: celda */ ?>
            <td>
<?php /* if: ejecuta solo si la condición es verdadera; $fila: una fila (registro) de la tabla */ ?>
              <?php if ($fila["stock"] > 0): ?>
<?php /* <form>: formulario que envía datos */ ?>
                <form method="post" action="carrito_accion.php">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                  <input type="hidden" name="accion" value="agregar">
<?php /* <input>: campo de entrada o dato oculto */ ?>
                  <input type="hidden" name="tabla" value="cinturones">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; $id: número identificador */ ?>
                  <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
<?php /* <input>: campo de entrada o dato oculto; echo: escribe en la página; $fila: una fila (registro) de la tabla */ ?>
                  <input type="number" name="cantidad" value="1" min="1" max="<?php echo $fila["stock"]; ?>">
<?php /* <button>: botón */ ?>
                  <button class="btn btn-sm btn-todomoda">Agregar</button>
<?php /* cierra una etiqueta HTML */ ?>
                </form>
<?php /* else: lo que se hace si no se cumplió; endif: termina el if */ ?>
              <?php else: ?>Agotado<?php endif; ?>
<?php /* cierra una etiqueta HTML */ ?>
            </td>
<?php /* endif: termina el if */ ?>
          <?php endif; ?>
<?php /* cierra una etiqueta HTML */ ?>
        </tr>
<?php /* endwhile: termina el while */ ?>
      <?php endwhile; ?>
<?php /* cierra una etiqueta HTML */ ?>
    </table>
<?php /* cierra una etiqueta HTML */ ?>
  </div>
<?php /* <a>: enlace */ ?>
  <a href="catalogo_general.php" class="btn btn-todomoda">Volver al catálogo</a>
<?php /* cierra una etiqueta HTML */ ?>
</div>
<?php /* include: trae el código de otro archivo */ ?>
<?php include "footer.php"; ?>
