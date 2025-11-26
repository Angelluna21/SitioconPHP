<?php
function validaNombre(false|string $nombre)
{
 if ($nombre === false) throw new Exception("Falta el parámetro nombre.");
 $trimNombre = trim($nombre);
 if ($trimNombre === "") throw new Exception("El nombre no puede estar vacío.");
 return $trimNombre;
}