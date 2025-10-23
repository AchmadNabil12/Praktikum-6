<?php
echo "<h3>Tugas Deret PHP</h3>";

$a = [4, 6, 9, 13, 18];
$a[] = $a[4] + 6;
$a[] = $a[5] + 7;
echo "a) " . implode(" ", $a) . "<br>";

$b = [2, 2, 3, 3, 4];
$b[] = 4;
$b[] = 5;
echo "b) " . implode(" ", $b) . "<br>";

$c = [1, 9, 2, 10, 3];
$c[] = 11;
$c[] = 4;
echo "c) " . implode(" ", $c) . "<br>";
?>