<?php
$raiz = "";
include $raiz . "logica/requiere_sesion.php";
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
    $nombreTabla = str_replace(".php", "", $categoria["archivo"]);
    $resultadoProductos = mysqli_query($con, "SELECT COUNT(*) AS cantidad FROM `$nombreTabla`");
    $cantidadProductos = mysqli_fetch_assoc($resultadoProductos)["cantidad"];
    $tarjetas["subcategorias/" . $categoria["archivo"]] = [
        "titulo" => $categoria["id"] . ". " . $categoria["subcategoria"],
        "texto" => $cantidadProductos . " productos"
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
