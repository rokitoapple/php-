<?php

echo "La fecha actual es: " . date(format: "d/m/Y"). "<br>";

$actual = new DateTime('');
$finDeAnio = new DateTime('December 31');
$diferencia = $actual->diff($finDeAnio);

echo "Los dias que faltan para fin de año son: " .$diferencia->days . "<br>";

$fechaDeNacimiento = new DateTime('2006-07-12');
$edad = $fechaDeNacimiento->diff($actual)-> y;
echo "La edad es " .$edad;
?>