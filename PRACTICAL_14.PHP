<?php

$min = 1;
$max = 100;

$random = rand($min, $max);
echo "Random Number between $min and $max: " . $random . "<br><br>";


$num = 25;

echo "Decimal Number: " . $num . "<br>";
echo "Binary: " . decbin($num) . "<br>";
echo "Octal: " . decoct($num) . "<br>";
echo "Hexadecimal: " . dechex($num) . "<br><br>";


$angle = 30;

$radian = deg2rad($angle);

echo "Angle: " . $angle . " degrees<br>";
echo "Sin: " . sin($radian) . "<br>";
echo "Cos: " . cos($radian) . "<br>";
echo "Tan: " . tan($radian) . "<br>";

?>