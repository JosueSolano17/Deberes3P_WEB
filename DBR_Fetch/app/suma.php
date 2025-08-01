<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['num1'];
    $b = $_POST['num2'];
    $suma = $a + $b;
    echo "La suma es: $suma";
}
?>
