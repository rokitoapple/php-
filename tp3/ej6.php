<?php
$num = 5;

echo "<h3> Tabla de multiplicar de $num</h3>";
echo "<table-border = '1' cellpadding = '5' ";
for ($i = 1; $i  <=10; $i++){
    echo "<tr><td>$numero x $i <td><td>" . ($num * $i) . "<tr><td>";
}
echo "</table>";

 ?>