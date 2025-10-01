<?php 
function mayorDeTres($a, $b, $c){
    return max($a, $b, $c);
}

echo "Mayor de (2, 1, 5): " . mayorDeTres(2, 1, 5) , "<br>";
echo "Mayor de (4, 3, 1): " . mayorDeTres(4, 3, 3) , "<br>";
?>