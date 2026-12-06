<?php
require_once __DIR__ . '/auth.php';
exigir_admin();
require_once __DIR__ . '/../conexion.php';
mysqli_set_charset($con, "utf8mb4");

/* Cada tabla y sus campos permitidos. Esto evita recibir nombres SQL desde el formulario. */
$categorias = [
    'accesorios' => ['nombre'=>'Accesorios', 'catalogo'=>1, 'campos'=>['tipo'=>'Tipo','color'=>'Color']],
    'seccion_infantil' => ['nombre'=>'Sección Infantil', 'catalogo'=>2, 'campos'=>['personaje'=>'Personaje','producto'=>'Producto']],
    'carteras_mochilas' => ['nombre'=>'Carteras y Mochilas', 'catalogo'=>3, 'campos'=>['modelo'=>'Modelo']],
    'biyuteria' => ['nombre'=>'Biyutería', 'catalogo'=>4, 'campos'=>['producto'=>'Producto','material'=>'Material']],
    'accesorios_pelo' => ['nombre'=>'Accesorios de Pelo', 'catalogo'=>5, 'campos'=>['producto'=>'Producto']],
    'cinturones' => ['nombre'=>'Cinturones', 'catalogo'=>6, 'campos'=>['producto'=>'Producto','talle'=>'Talle','color'=>'Color']],
    'make_up' => ['nombre'=>'Make Up', 'catalogo'=>7, 'campos'=>['producto'=>'Producto']],
    'fragancia_kbeauty_selfcare' => ['nombre'=>'Fragancia, K-Beauty y Self-Care', 'catalogo'=>8, 'campos'=>['categoria'=>'Categoría','producto'=>'Producto']],
    'papeleria_libro_giftcard' => ['nombre'=>'Papelería, Libros y Gift Card', 'catalogo'=>9, 'campos'=>['producto'=>'Producto','uso_tipo'=>'Uso / Tipo']],
    'invierno_botellas_loncheras' => ['nombre'=>'Invierno, Botellas y Loncheras', 'catalogo'=>10, 'campos'=>['producto'=>'Producto','temporada'=>'Temporada']],
    'peluches_tazas' => ['nombre'=>'Peluches y Tazas', 'catalogo'=>11, 'campos'=>['producto'=>'Producto','personaje'=>'Personaje']]
];

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$tabla = $_GET['tabla'] ?? $_POST['tabla'] ?? 'accesorios';
if (!isset($categorias[$tabla])) $tabla = 'accesorios';
$categoria = $categorias[$tabla];
$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $precio = filter_var($_POST['precio'] ?? '', FILTER_VALIDATE_INT);
    $stock = filter_var($_POST['stock'] ?? '', FILTER_VALIDATE_INT);
    $etiqueta = ($_POST['id_etiqueta'] ?? '') === '' ? null : (int)$_POST['id_etiqueta'];

    $valores = [];
    foreach ($categoria['campos'] as $campo => $titulo) {
        $valores[$campo] = trim($_POST[$campo] ?? '');
    }

    $valido = $precio !== false && $precio >= 0 && $stock !== false && $stock >= 0;
    foreach ($valores as $valor) if ($valor === '') $valido = false;

    if ($accion === 'eliminar' && $id > 0) {
        $stmt = $con->prepare("DELETE FROM `$tabla` WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) $mensaje = "Producto eliminado.";
        else $error = "No se pudo eliminar. " . $stmt->error;
    } elseif ($accion === 'guardar' && $valido) {
        if ($id > 0) {
            $partes = [];
            $tipos = '';
            $parametros = [];
            foreach ($valores as $campo => $valor) {
                $partes[] = "`$campo` = ?";
                $tipos .= 's';
                $parametros[] = $valor;
            }
            $partes[] = "precio = ?";
            $partes[] = "stock = ?";
            $partes[] = "id_etiqueta = ?";
            $tipos .= 'iii';
            $parametros[] = $precio;
            $parametros[] = $stock;
            $parametros[] = $etiqueta;
            $tipos .= 'i';
            $parametros[] = $id;

            $sql = "UPDATE `$tabla` SET " . implode(', ', $partes) . " WHERE id = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param($tipos, ...$parametros);
            if ($stmt->execute()) $mensaje = "Producto actualizado.";
            else $error = "No se pudo actualizar. " . $stmt->error;
        } else {
            $columnas = array_merge(['id_catalogo','id_etiqueta'], array_keys($valores), ['precio','stock']);
            $marcas = implode(',', array_fill(0, count($columnas), '?'));
            $sql = "INSERT INTO `$tabla` (`" . implode('`,`', $columnas) . "`) VALUES ($marcas)";
            $stmt = $con->prepare($sql);
            $catalogo = $categoria['catalogo'];
            $tipos = 'ii' . str_repeat('s', count($valores)) . 'ii';
            $parametros = array_merge([$catalogo, $etiqueta], array_values($valores), [$precio, $stock]);
            $stmt->bind_param($tipos, ...$parametros);
            if ($stmt->execute()) $mensaje = "Producto agregado.";
            else $error = "No se pudo agregar. " . $stmt->error;
        }
    } elseif ($accion === 'guardar') {
        $error = "Completá todos los campos. Precio y stock deben ser números enteros iguales o mayores que cero.";
    }
    $tabla = $_POST['tabla'];
    $categoria = $categorias[$tabla];
}

$editar = null;
if (isset($_GET['editar'])) {
    $idEditar = (int)$_GET['editar'];
    $stmt = $con->prepare("SELECT * FROM `$tabla` WHERE id = ?");
    $stmt->bind_param("i", $idEditar);
    $stmt->execute();
    $editar = $stmt->get_result()->fetch_assoc();
}

$etiquetas = $con->query("SELECT id, hashtag FROM etiquetas_caracteristicas ORDER BY hashtag");
$productos = $con->query("SELECT * FROM `$tabla` ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Administrar productos - TodoModa</title>
<style>
body{font-family:Arial,sans-serif;background:#fff7fa;color:#352630;margin:0}
header{background:#b94f79;color:white;padding:18px 5%;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap}
header a{color:white;margin-left:15px;text-decoration:none}
main{max-width:1100px;margin:25px auto;padding:0 15px}
.card{background:white;border:1px solid #f0d5e0;border-radius:12px;padding:18px;margin-bottom:20px}
h1,h2{color:#9f4568}
label{display:block;margin:10px 0 5px}
input,select{padding:10px;border:1px solid #ccc;border-radius:6px;width:100%;box-sizing:border-box}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}
button,.btn{display:inline-block;background:#b94f79;color:white;border:0;border-radius:6px;padding:10px 15px;text-decoration:none;cursor:pointer;margin-top:12px}
.btn-sec{background:#777}.btn-del{background:#b52b45}
table{width:100%;border-collapse:collapse;background:white}
th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
th{background:#f9e8ef}
.alert{padding:12px;border-radius:7px;margin:12px 0}.ok{background:#e2f5e8}.err{background:#ffe1e5}
.table-wrap{overflow-x:auto}
</style>
</head>
<body>
<header><strong>TodoModa | Administración</strong><nav><a href="index.php">Productos</a><a href="consultas.php">Consultas</a><a href="../index.html">Volver a la tienda</a><a href="logout.php">Cerrar sesión</a></nav></header>
<main>
<h1>Administrar productos</h1>
<p>Elegí una categoría para agregar, editar o eliminar sus productos.</p>
<?php if ($mensaje): ?><div class="alert ok"><?=e($mensaje)?></div><?php endif; ?>
<?php if ($error): ?><div class="alert err"><?=e($error)?></div><?php endif; ?>

<section class="card">
<form method="get">
<label for="tabla">Categoría</label>
<select name="tabla" id="tabla" onchange="this.form.submit()">
<?php foreach ($categorias as $nombreTabla=>$cat): ?>
<option value="<?=e($nombreTabla)?>" <?=$tabla===$nombreTabla?'selected':''?>><?=e($cat['nombre'])?></option>
<?php endforeach; ?>
</select>
<noscript><button type="submit">Ver categoría</button></noscript>
</form>
</section>

<section class="card">
<h2><?=$editar ? 'Editar producto' : 'Agregar producto'?>: <?=e($categoria['nombre'])?></h2>
<form method="post">
<input type="hidden" name="tabla" value="<?=e($tabla)?>">
<input type="hidden" name="accion" value="guardar">
<input type="hidden" name="id" value="<?=e($editar['id'] ?? 0)?>">
<div class="grid">
<?php foreach ($categoria['campos'] as $campo=>$titulo): ?>
<div><label><?=e($titulo)?></label><input name="<?=e($campo)?>" required value="<?=e($editar[$campo] ?? '')?>"></div>
<?php endforeach; ?>
<div><label>Precio</label><input type="number" name="precio" min="0" step="1" required value="<?=e($editar['precio'] ?? '')?>"></div>
<div><label>Stock</label><input type="number" name="stock" min="0" step="1" required value="<?=e($editar['stock'] ?? '')?>"></div>
<div><label>Etiqueta</label><select name="id_etiqueta"><option value="">Sin etiqueta</option>
<?php while ($et = $etiquetas->fetch_assoc()): ?>
<option value="<?=$et['id']?>" <?=isset($editar['id_etiqueta']) && (int)$editar['id_etiqueta']===(int)$et['id']?'selected':''?>><?=e($et['hashtag'])?></option>
<?php endwhile; ?>
</select></div>
</div>
<button type="submit"><?= $editar ? 'Guardar cambios' : 'Agregar producto' ?></button>
<?php if ($editar): ?><a class="btn btn-sec" href="index.php?tabla=<?=e($tabla)?>">Cancelar</a><?php endif; ?>
</form>
</section>

<section class="card">
<h2>Productos de <?=e($categoria['nombre'])?></h2>
<div class="table-wrap"><table>
<thead><tr><th>ID</th><?php foreach($categoria['campos'] as $titulo): ?><th><?=e($titulo)?></th><?php endforeach; ?><th>Precio</th><th>Stock</th><th>Acciones</th></tr></thead>
<tbody>
<?php while ($p = $productos->fetch_assoc()): ?>
<tr><td><?=$p['id']?></td>
<?php foreach(array_keys($categoria['campos']) as $campo): ?><td><?=e($p[$campo])?></td><?php endforeach; ?>
<td>$<?=number_format((float)$p['precio'],0,',','.')?></td><td><?=$p['stock']?></td>
<td class="actions"><a class="btn" href="index.php?tabla=<?=e($tabla)?>&editar=<?=$p['id']?>">Editar</a>
<form method="post" style="display:inline" onsubmit="return confirm('¿Seguro que querés eliminar este producto?')">
<input type="hidden" name="tabla" value="<?=e($tabla)?>"><input type="hidden" name="id" value="<?=$p['id']?>"><input type="hidden" name="accion" value="eliminar">
<button class="btn-del" type="submit">Eliminar</button></form></td></tr>
<?php endwhile; ?>
</tbody></table></div>
</section>
</main>
</body>
</html>
