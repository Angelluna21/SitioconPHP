<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width">
 <title>Gestión de Clientes</title>
 <link rel="stylesheet" href="estilos.css">
</head>
<body>
 <header>
  <p>
   <button type="button" id="hamburguesa" popovertarget="navegacionDelSitio" aria-controls="navegacionDelSitio" aria-label="Abrir menú">
    ≡
   </button>
  </p>
  
  <nav popover="auto" id="navegacionDelSitio">
   <h2>Menú</h2>
   <?php require "navegacion.php" ?>
  </nav>
  
  <nav id="navegacionAncha">
   <?php require "navegacion.php" ?>
  </nav>
 </header>
 <main>