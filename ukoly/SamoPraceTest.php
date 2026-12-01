<?php
echo "<h1>Vyhodnocení písemného testu</h1>";
echo "<h2>A-Základní údaje</h2>";
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;
echo "<p>";
echo "Celkový počet žáků: ";
echo (count($points));
echo "</p>";


echo "<p>";
echo "První výsledek: ";
echo "<b>";
echo $points[0];
echo " bodů";
echo "</b>";
echo "</p>";

echo "<p>";
echo "Poslední výsledek: ";
echo "<b>";
echo $points[8];
echo " bodů";
echo "</b>";
echo "</p>";

echo "<br>";

echo "<h2>B-Seznam výsledků</h2>";

echo "<ul>";
foreach ($points as $point) {
    echo "<li>$point</li>";
};
echo "</ul>";
$sum = 0;
foreach ($points as $point) {
    $sum += $point;
}
$sum = $sum / count($points);
echo $sum;
echo "<br>";

$splnilo = 0;
$nesplnilo = 0;

foreach ($points as $point) {
    if ($point >= 15) {
        $splnilo++;
    } else if ($point < 15) {
        $nesplnilo++;
    }
}
echo $splnilo;
echo "<br>";
echo $nesplnilo;
echo "<br>";
$tiDobry = 0;
foreach ($points as $point) {
    if ($point >= 25) {
        $tiDobry++;
    }
}
$max = 0;
foreach ($points as $point) {
    if ($max > $point) {
        $max = $point;
    }
}