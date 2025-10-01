    <?php
    function factorial($n) {
        if ($n <= 1) {
            return 1;
        } else {
            return $n * factorial($n - 1);
        }
    }

    echo "Factorial de 5: " . factorial(5) . "<br>";
    echo "Factorial de 7: " . factorial(7) . "<br>";

    ?>