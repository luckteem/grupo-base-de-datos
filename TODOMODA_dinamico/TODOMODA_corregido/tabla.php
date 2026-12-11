<?php
include "requiere_sesion.php";
include "funciones.php";

$tabla = $_GET["t"] ?? "";
$privada = in_array($tabla, $privadas, true);
if (!in_array($tabla, tablas($con), true) || ($privada && !$esAdmin)) {
    header("Location: index.php");
    exit;
}
$cols = columnas($con, $tabla);
unset($cols["password"]);
$pk = clave($cols);
$fks = foraneas($con, $tabla);
$editar = $esAdmin && !$privada;
$error = "";

if ($editar && $_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";
    $id = mysqli_real_escape_string($con, $_POST["id"] ?? "");
    $datos = [];
    foreach ($cols as $n => $c) {
        if (!isset($_POST["campo"][$n]) || $c["generada"] != "") { continue; }
        $v = $_POST["campo"][$n];
        if ($v === "" && $accion === "agregar" && ($c["nulo"] === "YES" || $c["defecto"] !== null)) { continue; }
        $datos[q($n)] = ($v === "" && $c["nulo"] === "YES") ? "null" : "'" . mysqli_real_escape_string($con, $v) . "'";
    }
    try {
        $ok = true;
        if ($accion === "agregar") {
            $ok = mysqli_query($con, "insert into " . q($tabla) . " (" . implode(", ", array_keys($datos)) . ") values (" . implode(", ", $datos) . ")");
        } elseif ($accion === "actualizar" && $pk && $datos) {
            $cambios = [];
            foreach ($datos as $n => $v) { $cambios[] = "$n = $v"; }
            $ok = mysqli_query($con, "update " . q($tabla) . " set " . implode(", ", $cambios) . " where " . q($pk) . " = '$id'");
        } elseif ($accion === "eliminar" && $pk) {
            $ok = mysqli_query($con, "delete from " . q($tabla) . " where " . q($pk) . " = '$id'");
        }
        if ($ok) {
            header("Location: tabla.php?t=" . urlencode($tabla));
            exit;
        }
        $error = mysqli_error($con);
    } catch (mysqli_sql_exception $e) {
        $error = $e->getMessage();
    }
}

$titulo = titulo($con, $tabla);
$tituloPagina = $titulo . " - TODOMODA";
include "header.php";
$producto = !$esAdmin && es_producto($con, $tabla);
$registros = filas($con, "select * from " . q($tabla) . ($pk ? " order by " . q($pk) : ""));
$imagen = "";
foreach (glob("img/*.png") as $img) {
    if (strtolower($img) === strtolower("img/$tabla.png")) { $imagen = $img; }
}
// la clave autoincremental y las columnas generadas no se escriben a mano
function fija($c) { return strpos($c["extra"], "auto_increment") !== false || $c["generada"] != ""; }
?>
<div class="container mt-4">
    <h2 class="titulo"><?= htmlspecialchars($titulo) ?></h2>
    <?php if ($imagen): ?><p class="text-center"><img src="<?= htmlspecialchars($imagen) ?>" class="icono" alt=""></p><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <?php if ($editar): ?>
        <form method="post" id="nuevo" class="card p-3 mb-3">
            <?php foreach ($cols as $n => $c): if (fija($c)) { continue; } ?>
                <label class="small"><?= htmlspecialchars($n) ?></label>
                <?= campo($n, $c, "", $fks, "nuevo") ?>
            <?php endforeach; ?>
            <button name="accion" value="agregar" class="btn btn-success mt-2">Añadir</button>
        </form>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped bg-white text-center align-middle">
            <tr>
                <?php foreach ($cols as $n => $c): ?><th><?= htmlspecialchars($n) ?></th><?php endforeach; ?>
                <?php if (($editar && $pk) || $producto): ?><th>Acción</th><?php endif; ?>
            </tr>
            <?php foreach ($registros as $i => $r): ?>
                <tr>
                    <?php foreach ($cols as $n => $c): ?>
                        <td>
                            <?php if ($editar && $pk && $n !== $pk && !fija($c)): ?>
                                <?= campo($n, $c, $r[$n], $fks, "f$i") ?>
                            <?php else: ?>
                                <?= htmlspecialchars((string)($fks[$n][$r[$n]] ?? $r[$n])) ?>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                    <?php if ($editar && $pk): ?>
                        <td>
                            <form method="post" id="f<?= $i ?>">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($r[$pk]) ?>">
                                <button name="accion" value="actualizar" class="btn btn-sm btn-warning">Actualizar</button>
                                <button name="accion" value="eliminar" class="btn btn-sm btn-danger" formnovalidate onclick="return confirm('¿Eliminar?');">Eliminar</button>
                            </form>
                        </td>
                    <?php elseif ($producto): ?>
                        <td>
                            <?php if ($r["stock"] > 0): ?>
                                <form method="post" action="carrito_accion.php">
                                    <input type="hidden" name="accion" value="agregar">
                                    <input type="hidden" name="tabla" value="<?= htmlspecialchars($tabla) ?>">
                                    <input type="hidden" name="id_producto" value="<?= (int)$r["id"] ?>">
                                    <input type="number" name="cantidad" value="1" min="1" max="<?= (int)$r["stock"] ?>">
                                    <button class="btn btn-sm btn-todomoda">Agregar</button>
                                </form>
                            <?php else: ?>Agotado<?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <a href="index.php" class="btn btn-todomoda">Volver al inicio</a>
</div>
<?php include "footer.php"; ?>
