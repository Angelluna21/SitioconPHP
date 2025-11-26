<?php
require_once "Bd.php";
require "header.php"; // Diseño 

try {
 $bd = Bd::pdo();
 
 // Consultamos los clientes ordenados por nombre
 $stmt = $bd->prepare("SELECT CLI_ID, CLI_NOMBRE FROM CLIENTE ORDER BY CLI_NOMBRE");
 $stmt->execute();
 $lista = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

 <h1>Cartera de Clientes</h1>
 <p><a href="cliente-agrega.php"> + Nuevo Cliente</a></p>

 <ul>
 <?php 
 // Si no hay clientes, mostramos algun aviso
 if (count($lista) === 0) {
     echo "<li>No hay clientes registrados aún.</li>";
 }

 // Lista de clientes
 foreach ($lista as $modelo) {
  $id = htmlentities(urlencode($modelo["CLI_ID"]));
  $nombre = htmlentities($modelo["CLI_NOMBRE"]);
  
  // Enlace para editar
  echo "<li>
     <p>
      <a href='cliente-busca.php?id=$id'>$nombre</a>
     </p>
    </li>";
 } 
 ?>
 </ul>

<?php
} catch (Exception $error) {
 // Si falla algo, mostramos la página de error
 $errorHtml = htmlentities($error->getMessage());
 require "error.php";
}

require "footer.php"; 
?>