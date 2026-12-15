<?php
$prices = [450, 1200, 320, 2500, 890, 1500, 3100];
$prices[] = 950;
echo "<h1>Sklad elekroniky - přehled položek</h1>";
echo "<h2>1. Základní údaje</h2>";
echo "<p>";
echo "Celkový počet položek: ";
echo "<b>";
echo (count($prices));
echo "</b>";
echo "</p>";

echo "<p>";
echo "První položka: ";
echo "<b>";
echo $prices[0];
echo " Kč ";
echo "</b>";
echo "| Poslední položka: ";
echo "<b>";
echo $prices[7];
echo " Kč";
echo "</b>";
echo "</p>";
echo "<h2>2. Tabulka zboží</h2>";
echo "<table border='1'>";
echo "<tr>";
echo "<td>";
echo "<b>";
echo " Položka č. ";
echo "</b>";
echo "</td>";
echo "<td>";
echo "<b>";
echo " Cena(Kč) ";
echo "</b>";
echo "</td>";
echo "<td>";
echo "<b>";
echo " Cenová kategorie ";
echo "</b>";
echo "</td>";
echo "<td>";
echo "<b>";
echo " Poměr k maximu ";
echo "</b>";
echo "</td>";
echo "</tr>";

$k = 1;
foreach ($prices as $price) {
    echo "<tr>";
for ($i = 0; $i <= 3; $i++) {
echo "<td>";
echo $k;
echo "</td>";
$k++;
    }
    echo "</tr>";
}


echo "</table>";
echo "<br>";

$celkem = 0;
foreach ($prices as $price) {
    $celkem = $celkem + $price;
}
$max = 0;
foreach ($prices as $price) {
    if ($price > $max) {
        $max = $price;
    }
}
$vRozmezi = 0;
foreach ($prices as $price) {
    if ($price >= 500 && $price <= 1500) {
        $vRozmezi++;
    }
}
$delStem = 0;
foreach ($prices as $price) {
    if ($price%100==0) {
        $delStem++;
    }
}

echo "<h2>3. Statistika skldu</h2>";
echo "<lu>";
echo "<li>";
echo "Průměrná cena položky: ";
echo "<b>";
echo $celkem/count($prices);
echo " Kč";
echo "</b>";
echo "</li>";
echo "<li>";
echo "Nejdražší položka: ";
echo "<b>";
echo $max;
echo " Kč";
echo "</b>";
echo "</li>";
echo "<li>";
echo "Počet položek v rozmezí 500-1 500 Kč: ";
echo "<b>";
echo $vRozmezi;
echo "</b>";
echo "</li>";
echo "<li>";
echo "Počet položek dělitelné 100: ";
echo "<b>";
echo $delStem;
echo "</b>";
echo "</li>";
echo "</lu>";
echo "<h2>4. Zpětný výpis cen</h2>";

$carky = count($prices)-1;
$x = count($prices)-1;
foreach ($prices as $price) {
  echo $prices[$x];
        if ($carky > 0) {
            echo " | ";
            $carky = $carky - 1;
        }
$x = $x - 1;
}