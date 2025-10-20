<?php
$a = [4, 6, 9, 13, 18];
$diff = 2;
for ($i = 0; $i < 2; $i++) {
    $diff++;
    $a[] = end($a) + $diff;
}

$b = [2, 2, 3, 3, 4];
while (count($b) < 7) {
    $next = end($b);
    if ($b[count($b) - 1] == $b[count($b) - 2]) {
        $b[] = $next + 1;
    } else {
        $b[] = $next;
    }
}

$c = [1, 9, 2, 10, 3];
for ($i = 5; $i < 7; $i++) {
    if ($i % 2 == 1) {
        $c[] = end($c) + 1; 
    } else {
        $c[] = $c[$i - 2] + 1;
    }
}

echo implode(", ", $a) . "<br>";
echo implode(", ", $b) . "<br>";
echo implode(", ", $c) . "<br>";
?>
