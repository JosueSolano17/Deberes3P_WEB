<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = $_POST['numero'];
    for ($i = 1; $i <= 10; $i++) {
        echo "$n x $i = " . ($n * $i) . "<br>";
    }
}
?>
