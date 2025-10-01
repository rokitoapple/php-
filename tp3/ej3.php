<?php
$cadena = "Programar en PHP es divertido";

echo "Longitud: " . strlen($cadena) . "<br>";
echo "Cantidad de 'e': " . substr_count($cadena, "e") . "<br>";
echo "Invertida: " . strrev($cadena) . "<br>";
echo "Mayúsculas: " . strtoupper($cadena) . "<br>"; 