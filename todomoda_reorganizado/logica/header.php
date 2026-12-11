<?php
// Cabecera común de todas las páginas. Antes hay que definir $raiz y $tituloPagina
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($tituloPagina) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $raiz ?>estilo/todomoda.css" rel="stylesheet">
</head>
<body>
<?php include $raiz . "logica/navbar.php"; ?>
