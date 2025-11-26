<?php
require_once "recuperaEntero.php";

function recuperaIdEntero(string $parametro): int
{
 $id = recuperaEntero($parametro);
 if ($id === false) throw new Exception("Falta el parámetro $parametro.");
 if ($id === null) throw new Exception("El parámetro $parametro no puede estar vacío.");
 return $id;
}