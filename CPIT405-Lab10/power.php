<?php
// Recursive power
function power_recursive($base, $exp) {
    if ($exp == 0) return 1;
    return $base * power_recursive($base, $exp - 1);
}

// Iterative power
function power_iterative($base, $exp) {
    $result = 1;
    for ($i = 0; $i < $exp; $i++) {
        $result *= $base;
    }
    return $result;
}

// Testing
echo "Recursive: 2^5 = " . power_recursive(2, 5) . "<br>";
echo "Iterative: 3^4 = " . power_iterative(3, 4);
?>
