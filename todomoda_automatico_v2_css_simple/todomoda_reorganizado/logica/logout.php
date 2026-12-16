<?php
// Cierra la sesión y vuelve a la página de acceso
session_start();
$_SESSION = [];
session_destroy();
header("Location: ../acceso_restringido.php");
exit;
