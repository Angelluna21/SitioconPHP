<?php
require_once "Bd.php";
require_once "recuperaTexto.php";

try {
    $cue = recuperaTexto("cue");
    $matc = recuperaTexto("matc");

    if (!$cue || !$matc) throw new Exception("Faltan datos.");

    $bd = Bd::pdo();
    // Busqueda de usuario
    $stmt = $bd->prepare("SELECT * FROM USUARIO WHERE USU_CUE = :cue AND USU_MATC = :matc");
    $stmt->execute([':cue' => $cue, ':matc' => $matc]);
    
    if ($stmt->fetch()) {
        // Inicio de sesión correcto
        session_start();
        $_SESSION["usuario"] = $cue;
        header("location: index.php");
    } else {
        throw new Exception("Usuario o contraseña incorrectos.");
    }

} catch (Exception $error) {
    $errorHtml = htmlentities($error->getMessage());
    require "error.php";
}