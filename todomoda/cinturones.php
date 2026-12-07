<?php
include "requiere_sesion.php";

// Solo el administrador puede añadir, actualizar o eliminar
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$esAdmin) {
        die("Acceso denegado: solo el administrador.");
    }
    $accion = $_POST["accion"] ?? "";
    $id = (int)($_POST["id"] ?? 0);
    $producto = mysqli_real_escape_string($con, trim($_POST["producto"] ?? ""));
    $talle = mysqli_real_escape_string($con, trim($_POST["talle"] ?? ""));
    $color = mysqli_real_escape_string($con, trim($_POST["color"] ?? ""));
    $precio = max(0, (int)($_POST["precio"] ?? 0));
    $stock = max(0, (int)($_POST["stock"] ?? 0));
    $etq = (int)($_POST["id_etiqueta"] ?? 0);
    $etq = $etq > 0 ? $etq : "NULL";

    if ($accion === "agregar") {
        mysqli_query($con, "INSERT INTO cinturones (id_catalogo, id_etiqueta, producto, talle, color, precio, stock) VALUES (6, $etq, '$producto', '$talle', '$color', $precio, $stock)");
    }
    if ($accion === "actualizar") {
        mysqli_query($con, "UPDATE cinturones SET id_etiqueta = $etq, producto = '$producto', talle = '$talle', color = '$color', precio = $precio, stock = $stock WHERE id = $id");
    }
    if ($accion === "eliminar") {
        mysqli_query($con, "DELETE FROM cinturones WHERE id = $id");
    }
    header("Location: cinturones.php");
    exit;
}

$etiquetas = [];
$resEtq = mysqli_query($con, "SELECT id, hashtag FROM etiquetas_caracteristicas");
while ($e = mysqli_fetch_assoc($resEtq)) {
    $etiquetas[$e["id"]] = $e["hashtag"];
}
$productos = mysqli_query($con, "SELECT * FROM cinturones ORDER BY id");

$tituloPagina = "Cinturones - TODOMODA";
include "header.php";
?>
<div class="container mt-4">
  <h2 class="titulo">Cinturones</h2>
  <p class="text-center"><img src="img/Cinturones.png" class="icono" alt="Cinturones"></p>

  <?php if ($esAdmin): ?>
  <form method="post" class="card p-3 mb-3">
    <input type="hidden" name="accion" value="agregar">
    <input name="producto" placeholder="Producto" class="form-control mb-1" required>
    <input name="talle" placeholder="Talle" class="form-control mb-1" required>
    <input name="color" placeholder="Color" class="form-control mb-1" required>
    <input type="number" name="precio" min="0" placeholder="Precio" class="form-control mb-1" required>
    <input type="number" name="stock" min="0" placeholder="Stock" class="form-control mb-1" required>
    <select name="id_etiqueta" class="form-select mb-1">
      <option value="">Sin etiqueta</option>
      <?php foreach ($etiquetas as $idE => $hashtag): ?>
        <option value="<?php echo $idE; ?>"><?php echo htmlspecialchars($hashtag); ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-success">Añadir</button>
  </form>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-striped bg-white text-center align-middle">
      <tr><th>ID</th><th>Producto</th><th>Talle</th><th>Color</th><th>Precio</th><th>Stock</th><th>Etiqueta</th><th>Acción</th></tr>
      <?php while ($fila = mysqli_fetch_assoc($productos)): $id = (int)$fila["id"]; ?>
        <tr>
          <td><?php echo $id; ?></td>
          <?php if ($esAdmin): ?>
            <td><input form="f<?php echo $id; ?>" name="producto" value="<?php echo htmlspecialchars($fila["producto"]); ?>" class="form-control form-control-sm" required></td>
            <td><input form="f<?php echo $id; ?>" name="talle" value="<?php echo htmlspecialchars($fila["talle"]); ?>" class="form-control form-control-sm" required></td>
            <td><input form="f<?php echo $id; ?>" name="color" value="<?php echo htmlspecialchars($fila["color"]); ?>" class="form-control form-control-sm" required></td>
            <td><input form="f<?php echo $id; ?>" type="number" min="0" name="precio" value="<?php echo $fila["precio"]; ?>" class="form-control form-control-sm"></td>
            <td><input form="f<?php echo $id; ?>" type="number" min="0" name="stock" value="<?php echo $fila["stock"]; ?>" class="form-control form-control-sm"></td>
            <td>
              <select form="f<?php echo $id; ?>" name="id_etiqueta" class="form-select form-select-sm">
                <option value="">Sin etiqueta</option>
                <?php foreach ($etiquetas as $idE => $hashtag): ?>
                  <option value="<?php echo $idE; ?>" <?php if ($idE == $fila["id_etiqueta"]) echo "selected"; ?>><?php echo htmlspecialchars($hashtag); ?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
              <form method="post" id="f<?php echo $id; ?>">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <button name="accion" value="actualizar" class="btn btn-sm btn-warning">Actualizar</button>
                <button name="accion" value="eliminar" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?');">Eliminar</button>
              </form>
            </td>
          <?php else: ?>
            <td><?php echo htmlspecialchars($fila["producto"]); ?></td>
            <td><?php echo htmlspecialchars($fila["talle"]); ?></td>
            <td><?php echo htmlspecialchars($fila["color"]); ?></td>
            <td>$<?php echo $fila["precio"]; ?></td>
            <td><?php echo $fila["stock"]; ?></td>
            <td><?php echo htmlspecialchars($etiquetas[$fila["id_etiqueta"]] ?? "-"); ?></td>
            <td>
              <?php if ($fila["stock"] > 0): ?>
                <form method="post" action="carrito_accion.php">
                  <input type="hidden" name="accion" value="agregar">
                  <input type="hidden" name="tabla" value="cinturones">
                  <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                  <input type="number" name="cantidad" value="1" min="1" max="<?php echo $fila["stock"]; ?>">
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
<?php include "footer.php"; ?>
