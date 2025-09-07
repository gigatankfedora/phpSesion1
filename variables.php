<?php
$nombre = "Charles";
$edad = 23;
$altura = 1.75;

// Constante en PHP (no cambia su valor)
define("PI", 3.1416);
define("e",2.001);
// Mostramos los valores
echo "Hola, mi nombre es $nombre<br>";
echo "Tengo $edad años<br>";
echo "Mido $altura metros<br>";
echo "El valor de PI es: " . PI . "<br>";
echo "El valor de Euler es: ".e ."<br>";

// Ver el tipo de dato
var_dump($nombre);
var_dump($edad);
var_dump($altura);
?>