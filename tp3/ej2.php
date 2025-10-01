<?php 
$alumnos = [
    ["nombre" => "Rocco", "edad" => 18, "nota" => 8],
    ["nombre" => "Miguel", "edad" => 54, "nota" => 7],
    ["nombre" => "Charly", "edad" => 58, "nota" => 9],
    ["nombre" => "Leo", "edad" => 57, "nota" => 10],
    ["nombre" => "Marcelo", "edad" => 51, "nota" => 6],
];

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Nombre</th><th>Edad</th><th>Nota</th></tr>";
$total = 0;

foreach ($alumnos as $alumno) {
    echo "<tr>";
    echo "<td>{$alumno['nombre']}</td>";
    echo "<td>{$alumno['edad']}</td>";
    echo "<td>{$alumno['nota']}</td>";
    echo "</tr>";
    $total += $alumno['nota'];
}

$promedio = $total /  count($alumnos);
echo "</table>";
echo "<p>Promedio de notas: $promedio</p>";
?>