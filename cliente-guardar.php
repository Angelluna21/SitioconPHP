<?php
require_once "Bd.php";
require_once "recuperaTexto.php";
require_once "validaNombre.php";

try {
    // Validar el nombre
    $nombre = recuperaTexto("nombre");
    $nombre = validaNombre($nombre);

    // Conexion BD
    $pdo = Bd::pdo();

    // Insertar el nuevo cliente
    $stmt = $pdo->prepare("INSERT INTO CLIENTE (CLI_NOMBRE) VALUES (:CLI_NOMBRE)");
    $stmt->execute([":CLI_NOMBRE" => $nombre]);

    header("location: clientes.php");
    
} catch (Exception $error) {

    // Si falla el proceso, mostrar el error
    $errorHtml = htmlentities($error->getMessage());
    require "error.php";
}