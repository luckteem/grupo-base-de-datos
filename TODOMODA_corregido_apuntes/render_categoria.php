<?php
// Función reutilizable para mostrar cualquier subcategoría del catálogo.
// Recibe la conexión a la base de datos, la tabla a consultar,
// el título, la imagen, las columnas a mostrar y si el usuario es administrador.
function mostrarSubcategoria($con, $tabla, $titulo, $imagen, $columnas, $esAdmin = false) {

    // Permite usar variables globales definidas fuera de esta función.
    // Estas variables suelen estar relacionadas con la sesión actual.
    global $sesionIniciada, $idCliente, $idCarritoActual, $nombreUsuario;

    // Construye el título de la página concatenando el título recibido
    // con el nombre del sitio.
    $tituloPagina = $titulo . " - TODOMODA";

    // Carga el encabezado común del sitio (menú, estilos, etc.).
    include "header.php";

    // Crea un arreglo vacío donde luego se almacenarán todas las etiquetas.
    $etiquetas = [];

    // Consulta la tabla de etiquetas para obtener el id y hashtag de cada una.
    $resEtq = mysqli_query(
        $con,
        "SELECT id, hashtag FROM etiquetas_caracteristicas ORDER BY id ASC"
    );

    // Recorre una por una todas las etiquetas obtenidas desde MySQL.
    while ($e = mysqli_fetch_assoc($resEtq)) {

        // Guarda cada etiqueta usando el id como índice.
        // Ejemplo:
        // $etiquetas[1] = "#Y2K";
        $etiquetas[$e["id"]] = $e["hashtag"];
    }

    // Obtiene todos los registros de la tabla indicada.
    // El nombre de la tabla viene en la variable $tabla.
    $productos = mysqli_query(
        $con,
        "SELECT * FROM `$tabla` ORDER BY id ASC"
    );

    // Obtiene únicamente los nombres reales de las columnas.
    // Ejemplo:
    // ["tipo","color","precio"]
    $camposKeys = array_keys($columnas);
?>
  <?php if ($esAdmin): ?>

<!-- Formulario para agregar nuevos productos -->
<form method="post" action="admin_accion.php" class="card p-3 mb-3">

    <!-- Indica que la acción será agregar -->
    <input type="hidden" name="accion" value="agregar">

    <!-- Envía la tabla sobre la cual se trabajará -->
    <input type="hidden" name="tabla" value="<?= htmlspecialchars($tabla) ?>">

    <!-- Página a la que se volverá después de la operación -->
    <input
        type="hidden"
        name="volver"
        value="<?= htmlspecialchars($tabla . ".php") ?>"
    >

    <?php
    // Contador para nombrar automáticamente campo1, campo2, campo3...
    $i = 1;

    // Recorre todas las columnas configuradas para esta categoría.
    foreach ($columnas as $colCampo => $colTitulo):
    ?>

        <!-- Genera dinámicamente cada input necesario -->
        <input
            name="campo<?= $i++ ?>"
            placeholder="<?= htmlspecialchars($colTitulo) ?>"
            class="form-control mb-1"
            required
        >

    <?php endforeach; ?>  

    <?php while ($fila = mysqli_fetch_assoc($productos)): ?>

    <?php
    // Obtiene el id del producto actual y lo convierte a entero.
    $id = (int)$fila["id"];
    ?>

<tr>

    <!-- Muestra el ID del producto -->
    <td><?= $id ?></td>

    <?php if ($esAdmin): ?>

        <?php
        // Genera una celda editable para cada columna configurada.
        $i = 1;

        foreach ($camposKeys as $colCampo):
        ?>

        <td>

            <!-- Campo editable con el valor actual del producto -->
            <input
                form="f<?= $id ?>"
                name="campo<?= $i++ ?>"
                value="<?= htmlspecialchars((string)$fila[$colCampo]) ?>"
                class="form-control form-control-sm"
                required
            >

        </td>

        <?php endforeach; ?>
