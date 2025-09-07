<?php
// ESTRUCTURAS DE CONTROL EN PHP

echo "<h2>1. IF / ELSE / ELSEIF</h2>";
$edad = 20;

if ($edad < 18) {
    echo "Eres menor de edad.<br>";
} elseif ($edad >= 18 && $edad < 65) {
    echo "Eres adulto.<br>";
} else {
    echo "Eres adulto mayor.<br>";
}

echo "<hr>";


echo "<h2>2. SWITCH</h2>";
$dia = "lunes";

switch ($dia) {
    case "lunes":
        echo "Ánimo, empieza la semana.<br>";
        break;
    case "viernes":
        echo "¡Por fin viernes!<br>";
        break;
    case "sábado":
    case "domingo":
        echo "Es fin de semana 🎉<br>";
        break;
    default:
        echo "Día normal.<br>";
}

echo "<hr>";


echo "<h2>3. WHILE</h2>";
$i = 1;
while ($i <= 5) {
    echo "Número: $i<br>";
    $i++;
}

echo "<hr>";


echo "<h2>4. FOR</h2>";
for ($j = 1; $j <= 5; $j++) {
    echo "Contador: $j<br>";
}

echo "<hr>";


echo "<h2>5. FOREACH</h2>";
$frutas = ["Manzana", "Banana", "Cereza"];

foreach ($frutas as $fruta) {
    echo "Fruta: $fruta<br>";
}
?>
