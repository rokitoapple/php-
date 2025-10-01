<form action="ej5.php" method="post">
    <label for="frase">Ingrese una frase</label>
    <input type="text" id="frase" name="frase" required>
    <button type="submit">Enviar</button>
</form>
<?php

    $fraseing = strtolower($_POST['frase']); 

    echo "Datos de la palabra" . "<br>";
    echo "Cantidad de palabras: " .$cantidadPalabras = str_word_count($fraseing) . "<br>";
    echo "Cantidad de letras: " .$cantidadLetras = strlen($fraseing) . "<br>";
    echo "La palabra más larga es: <strong>$palabraMasLarga</strong>";

?>