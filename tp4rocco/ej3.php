<?php
function esPalindromo($texto){
    $texto = strtoupper (str_replace(" ", "", $texto));
    return strrev($texto) == $texto;

};

$texto = "PHP";

echo esPalindromo($texto) ? "El texto:  ". $texto. " es palindromo" : "El texto: " .$texto. "No es palindromo";

?>