<?php

$product = [
   'Název' => 'chleba',
    'Kategorie' => 'pecivo',
    'Cena' => '20',
    'Skladem' => 'true'

    ];
echo "<table border='1'>";
foreach ($product as $key => $value) {
    echo "<tr>";
    echo "<td><b>$key</b></td>";
    echo "<td>$value</td>";
    echo "</tr>";
}
echo "</table>";