<?php require "header.php"; ?>
   <h1 style="color:red">Error del Sistema</h1>
   <p><?= isset($errorHtml) ? $errorHtml : "Error desconocido." ?></p>
   <p><a href="clientes.php">Volver al inicio</a></p>
<?php require "footer.php"; ?>