<?php

// Recupera la sesión actual.
session_start();

// Vacía todas las variables de sesión.
$_SESSION = [];

// Destruye completamente la sesión.
session_destroy();

// Redirecciona al login.
header("Location: login.php");

// Finaliza el script.
exit;