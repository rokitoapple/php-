<form action="" method="post">
    <label for="pesos">Ingrese el monto en pesos:</label>
    <input type="number" id="pesos" name="pesos" step="0.01" required>
    <button type="submit">Convertir</button>
</form>

<?php


if (isset($_POST['pesos'])) {
$montoing = $_POST['pesos'];

function aDolar ($p){
    $tasaDolar = 1/1375;
    return $p*$tasaDolar;
};

function aEuros ($p){
    $tasaEuro = 1/1600;
    return $p*$tasaEuro;
};

echo "La conversión a dólares es: U\$D " . round(aDolar($montoing), 2) . "<br>";
echo "La conversión a euros es: € " . round(aEuros($montoing), 2);

}
?>