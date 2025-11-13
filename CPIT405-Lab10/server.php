<?php
function power($base, $exp) {
    $result = 1;
    for ($i = 0; $i < $exp; $i++) {
        $result *= $base;
    }
    return $result;
}

if (isset($_GET["x"]) && isset($_GET["y"])) {
    $base = intval($_GET["x"]);
    $exp = intval($_GET["y"]);
    echo "Result = " . power($base, $exp);
}
?>
