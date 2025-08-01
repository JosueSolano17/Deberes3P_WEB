<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = $_POST['numero'];
    echo ($n % 2 === 0) ? "El número $n es <strong>Par</strong>" : "El número $n es <strong>Impar</strong>";
}
?>
