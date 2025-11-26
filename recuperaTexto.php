<?php
function recuperaTexto(string $parametro): false|string
{
 return isset($_REQUEST[$parametro]) ? $_REQUEST[$parametro] : false;
}