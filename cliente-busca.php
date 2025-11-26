<?php
require_once "Bd.php";
require_once "recuperaIdEntero.php";
require "header.php";

try {
 // Recuperamos el ID del cliente para editar
 $id = recuperaIdEntero("id");

 // Busqueda de datos para cliente con Id asignado
 $bd = Bd::pdo();
 $stmt = $bd->prepare("SELECT * FROM CLIENTE WHERE CLI_ID = :CLI_ID");
 $stmt->execute([":CLI_ID" => $id]);
 $datos = $stmt->fetch(PDO::FETCH_ASSOC);

 if ($datos === false) {
     throw new Exception("No se encontró el cliente seleccionado.");
 }

 $idHtml = htmlentities($datos["CLI_ID"]);
 $nombreHtml = htmlentities($datos["CLI_NOMBRE"]);

?>

 <form action="cliente-modifica.php" method="post">
  <h1>Editar Cliente</h1>
  <p><a href="clientes.php" style="color:red">Cancelar</a></p>

  <input name="id" type="hidden" value="<?= $idHtml ?>">

  <p>
   <label>
    Nombre Empresa/Cliente *
    <input name="nombre" value="<?= $nombreHtml ?>" required>
   </label>
  </p>

  <p>
      <button type="submit">Guardar Cambios</button>
      
      <button type="submit" formaction="cliente-elimina.php" 
         onclick="return confirm('¿Estás seguro de BORRAR a este cliente?');"
         style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; margin-left: 10px;">
        Eliminar Cliente
      </button>
  </p>
 </form>

<?php
} catch (Exception $error) {
 $errorHtml = htmlentities($error->getMessage());
 require "error.php";
}
require "footer.php";
?>