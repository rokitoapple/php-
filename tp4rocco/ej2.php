<form action="ej2.php" method="post">
    <label for="nombre">Ingresar el nombre a buscar</label>
    <input type="text" id="nombre" name="nombre" required>
    <button type="submit">Enviar</button>
</form>


<?php
$nombres = ["Marcelo", "Gonzalo", "Charly", "Willy", "Leonardo", "Joaquin", "Rocco", "Marcos", "Lucas", "Tomas"];

if (isset($_POST['nombre'])) {
    $nombreing = strtolower($_POST['nombre']);
    $posicion = false;

    foreach ($nombres as $indice => $nombre) {
        if (strtolower($nombre) == $nombreing) {
            $posicion = $indice;
        }
    }

    if($posicion !== false) {
        echo "El nombre <strong>" . htmlspecialchars($nombreing) . "</strong> esta en la posicion: $posicion <br>";
    } 
    else{
       echo "No se encontro el nombre <strong>" . htmlspecialchars($nombreing) . "</strong> <br>";
    }
}

?>