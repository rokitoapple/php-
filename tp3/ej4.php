<?php
$numeros = [];
for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

echo "Números generados: " . implode(", ", $numeros) . "<br>";
echo "Números pares: ";
foreach ($numeros as $num) {
    if ($num % 2 == 0) {
        echo "$num ";
    }
}

echo "<br>Máximo: " . max($numeros);
echo "<br>Mínimo: " . min($numeros);
?>
