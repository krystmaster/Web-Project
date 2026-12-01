<?php
echo "<h1>Vyhodnocení písemného testu</h1>";
echo "<h2>A-Základní údaje</h2>";
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;
echo "<p>";
echo "Celkový počet žáků: ";
echo "<b>";
echo (count($points));
echo "</b>";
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

echo "<h2>B-Seznam výsledků</h2>";
echo "<ol>";
foreach ($points as $point) {
    echo "<li>";
  echo $point;
  echo " bodů";
echo "</li>";
};
echo "</ol>";

echo "<h2>C-Součet a průměr</h2>";
$sum = 0;
foreach ($points as $point) {
    $sum += $point;
}
echo "<p>";
echo "Celkový součet bodů: ";
echo "<b>";
echo $sum;
echo "</b>";
echo "</p>";

$sum = $sum / count($points);
echo "<p>";
echo "Průměrný počet bodů: ";
echo "<b>";
echo $sum;
echo "</b>";
echo "</p>";

echo "<h2>D-Úspěšnost žáků</h2>";



$splnilo = 0;
$nesplnilo = 0;

foreach ($points as $point) {
    if ($point >= 15) {
        $splnilo++;
    } else if ($point < 15) {
        $nesplnilo++;
    }
}
echo "<p>";
echo "Test splnilo (≥ 15 bodů): ";
echo "<b>";
echo $splnilo;
echo " žáků";
echo "</b>";
echo "</p>";

echo "<p>";
echo "Test splnilo (< 15 bodů): ";
echo "<b>";
echo $nesplnilo;
echo " žáků";
echo "</b>";
echo "</p>";
echo "<h2>E-Výborní a maximum</h2>";

$tiDobry = 0;
foreach ($points as $point) {
    if ($point >= 25) {
        $tiDobry++;
    }
}
$max = 0;
foreach ($points as $point) {
    if ($max < $point) {
        $max = $point;
    }
}
echo "<p>";
echo "Počet výborných žáků (≥ 25 bodů): ";
echo "<b>";
echo $tiDobry;
echo "</b>";
echo "</p>";

echo "<p>";
echo "Nejvyšší dosažený počet bodů: ";
echo "<b>";
echo $max;
echo " bodů";
echo "</b>";
echo "</p>";

