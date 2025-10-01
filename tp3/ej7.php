<?php
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? true : false;
}

// Pruebas
$emails = ["usuario@correo.com", "correo@mal", "ejemplo@gmail.com"];
foreach ($emails as $e) {
    echo "$e => " . (validarEmail($e) ? "Válido" : "Inválido") . "<br>";
}
?>
