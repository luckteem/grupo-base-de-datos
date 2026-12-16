<?php
$raiz = "";
include $raiz . "logica/requiere_sesion.php";
include $raiz . "logica/limpiar_catalogo.php";
limpiarCategoriasSinTabla($con);
$tituloPagina = "Inicio - TODOMODA";
include $raiz . "logica/header.php";

// Una sola consulta trae las tres cantidades
$resultadoCantidades = mysqli_query($con, "SELECT (SELECT COUNT(*) FROM etiquetas_caracteristicas) AS etiquetas, (SELECT COUNT(*) FROM marcas_colaboracion) AS marcas, (SELECT COUNT(*) FROM sugerencias_regalo) AS regalos");
$cantidades = mysqli_fetch_assoc($resultadoCantidades);

// Cada tarjeta: página a la que lleva => título y texto
$tarjetas = [
    "catalogo_general.php" => ["titulo" => "Catálogo General", "texto" => "Todas las subcategorías"],
    "etiquetas_caracteristicas.php" => ["titulo" => "Etiquetas (#Hashtags)", "texto" => $cantidades["etiquetas"] . " etiquetas"],
    "marcas_colaboracion.php" => ["titulo" => "Marcas de Colaboración", "texto" => $cantidades["marcas"] . " colaboraciones"],
    "sugerencias_regalo.php" => ["titulo" => "Sugerencias de Regalo", "texto" => $cantidades["regalos"] . " sugerencias"]
];

// Se agregan las subcategorías con su cantidad de productos
$resultadoCategorias = mysqli_query($con, "SELECT id, subcategoria, archivo FROM catalogo_general ORDER BY id");
while ($categoria = mysqli_fetch_assoc($resultadoCategorias)) {
    $nombreTabla = preg_replace('/\.php$/i', '', $categoria["archivo"]);
    $cantidadProductos = "Tabla pendiente";
    if (preg_match('/^[a-zA-Z0-9_]+$/', $nombreTabla)) {
        $stmtExiste = mysqli_prepare($con, "SELECT COUNT(*) AS cantidad FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?");
        mysqli_stmt_bind_param($stmtExiste, "s", $nombreTabla);
        mysqli_stmt_execute($stmtExiste);
        $existeTabla = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmtExiste))["cantidad"] > 0;
        if ($existeTabla) {
            $stmtCampo = mysqli_prepare($con, "SELECT COUNT(*) AS cantidad FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = 'id_catalogo'");
            mysqli_stmt_bind_param($stmtCampo, "s", $nombreTabla);
            mysqli_stmt_execute($stmtCampo);
            $tieneRelacion = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCampo))["cantidad"] > 0;
            if ($tieneRelacion) {
                $resultadoProductos = mysqli_query($con, "SELECT COUNT(*) AS cantidad FROM `$nombreTabla` WHERE id_catalogo = " . (int)$categoria["id"]);
                if ($resultadoProductos) $cantidadProductos = mysqli_fetch_assoc($resultadoProductos)["cantidad"] . " productos";
            } else {
                $cantidadProductos = "Revisar estructura";
            }
        }
    }
    $tarjetas["subcategorias/categoria.php?id=" . (int)$categoria["id"]] = [
        "titulo" => $categoria["id"] . ". " . $categoria["subcategoria"],
        "texto" => $cantidadProductos
    ];
}
?>
<div class="portada text-center text-white py-5">
    <h1 class="display-4 fw-bold">TODOMODA</h1>
    <p class="lead">Catálogo dinámico conectado a MySQL</p>
</div>

<div class="container mt-4">
    <h2 class="titulo">Categorías</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        <?php foreach ($tarjetas as $pagina => $tarjeta): ?>
            <div class="col">
                <a href="<?= htmlspecialchars($pagina) ?>" class="text-decoration-none">
                    <div class="card h-100 text-center card-todomoda">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($tarjeta["titulo"]) ?></h5>
                            <p class="card-text text-muted"><?= $tarjeta["texto"] ?></p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include $raiz . "logica/footer.php"; ?>
