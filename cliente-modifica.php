<?php
require_once "Bd.php";
require_once "recuperaIdEntero.php";
require_once "recuperaTexto.php";
require_once "validaNombre.php";

try {
 $id = recuperaIdEntero("id");
 $nombre = recuperaTexto("nombre");
 $nombre = validaNombre($nombre);

 $bd = Bd::pdo();
 // Actualización de datos del cliente
 $stmt = $bd->prepare("UPDATE CLIENTE SET CLI_NOMBRE = :CLI_NOMBRE WHERE CLI_ID = :CLI_ID");
 $stmt->execute([
  ":CLI_NOMBRE" => $nombre,
  ":CLI_ID" => $id,
 ]);
// Redireccionamiento a la lista de clientes
 header("location: clientes.php");
} catch (Exception $error) {
 $errorHtml = htmlentities($error->getMessage());
 require "error.php";
}