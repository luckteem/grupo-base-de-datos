<?php
// abre dos carpetas para llegar hasta aca
$base = "../../";
$titulo = "Inicio";
// Importa el archivo proteger.php.
//Cuando PHP llega a esta linea, inserta el contenido de ese archivo aca mismo
include "../includes/proteger.php"; 
//-- Inicia la sesión.
// // Verifica que el usuario esté logueado.  
// //Si no lo está, lo redirige al login.

include "../includes/header.php";
// lo mismo con el header
// Carga el encabezado común del sitio
?>
<main>
    <div class="caja">
        <h2>Bienvenido, <?php echo //sirve para cualquier codificacion rara sea un texto y no se ejecute
        htmlspecialchars//Obtiene el nombre del usuario almacenado en la sesión.
        ($_SESSION["nombre"]); ?></h2>
        //Muestra un mensaje informando que el login fue exitoso.
        <p class="ok">Sesión iniciada correctamente.</p>
        // si se da el login, el ok puede mostrar el mensaje con color verde, ya que es una clase 
        // se enlasa con index.php si se toca el " boton " de ir al catalogo TODOMODA
        <p><a class="boton" href="../../index.php">Ir al catálogo TODOMODA</a></p>
      // se lleva a logout si se toca "cerrar sesion"
        <p><a href="logout.php">Cerrar sesión</a></p>
    </div>
</main>
<?php include "../includes/footer.php"; ?>
// pie de pagina