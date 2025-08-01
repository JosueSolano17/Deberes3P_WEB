<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $anio = $_POST['anio'];
    $actual = date("Y");
    $edad = $actual - $anio;
    echo "Tienes $edad años";
}
?>
