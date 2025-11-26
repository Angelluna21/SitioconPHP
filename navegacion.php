<?php 
// Verificacionde sesion 

@session_start(); 
?>

<ul>
 <li><a href="index.php">Clientes</a></li>

 <?php if (isset($_SESSION["usuario"])) { ?>
    <li><a href="cliente-agrega.php">Agregar Cliente</a></li>
    <li><a href="logout.php" style="color: red;">[Salir: <?= $_SESSION["usuario"] ?>]</a></li>
 <?php } else { ?>
    <li><a href="login.php">Iniciar Sesión</a></li>
 <?php } ?>
</ul>