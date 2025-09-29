<?php
//task 1
$b = 0;
$Beta = 3;
$z = 2;
$b = pow(($Beta + $z), -exp(1)) - (pow(cos(pow($z,4)), 3) + pow(tan(pow(($Beta - 1),-2)), 4) - 0.03) / (6.51 + sqrt(abs($Beta - $z)) + log(abs($z-1)));
echo "<b>Перше звдання:</b></br>За розрахунками b = ".$b."</br></br>";

//task 2
$x = 0.5;
$y = 0.2;
$result = (abs($x) <= 1 ) || (abs($x/$y) > 3);
echo "<b>Друге завдання:</b></br>Із заданим x = 0.5 та y = 0.2.</br>Результат = ";
var_dump($result);
echo "</br></br>";

//task 3
$y = pow(log(exp(1)), (1/3)) + pow(abs(cos(exp(1)) - 5), (1/5));
$x = sqrt(8.67 + exp($y) + abs($y));
$t = (pow($x, 2) - pow($y, 3)) / exp(-($x+$y));

echo "<b>Третє завдання:</b></br>За почерговим розрахунком даних ми отримали:</br>y = ".$y."</br>x = ".$x."</br>t = ".$t."</br>";
?>