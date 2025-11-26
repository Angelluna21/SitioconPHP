<?php
require_once "Bd.php";
require_once "recuperaIdEntero.php";

try {
 $id = recuperaIdEntero("id");

 $bd = Bd::pdo();
 // Borramos donde coincida el ID
 $stmt = $bd->prepare("DELETE FROM CLIENTE WHERE CLI_ID = :CLI_ID");
 $stmt->execute([":CLI_ID" => $id]);

 header("location: clientes.php");
} catch (Exception $error) {
 $errorHtml = htmlentities($error->getMessage());
 require "error.php";
}