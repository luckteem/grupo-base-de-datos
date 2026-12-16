<?php
// Si no hay sesión iniciada, manda a la página de acceso restringido
include_once $raiz . "logica/sesion_usuario.php";
if (!$sesionIniciada) {
    $_SESSION["pagina_pedida"] = basename($_SERVER["PHP_SELF"]);
    header("Location: " . $raiz . "acceso_restringido.php");
    exit;
}
