<?php
function celsiusAFahrenheit($c) {
    return ($c * 9/5) + 32;
}

function celsiusAKelvin($c) {
    return $c + 273.15;
}

$celsius = 25; // Aquí podrías usar un formulario para pedirlo al usuario
echo "Celsius: $celsius °C<br>";
echo "Fahrenheit: " . celsiusAFahrenheit($celsius) . " °F<br>";
echo "Kelvin: " . celsiusAKelvin($celsius) . " K<br>";
?>