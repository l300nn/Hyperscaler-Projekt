<?php
$zeilen = file("txt/Kosten.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$kosten = [];
foreach ($zeilen as $zeile) {
    $teile = explode("|", $zeile);
    $nr = (int) array_shift($teile);   // erste Zahl = Nummer, aus dem Array entfernt
    $kosten[$nr] = array_map('intval', $teile);  // der Rest = Kosten
}

echo $kosten[1][0];  // 5   (Nr. 1, erste Stufe)
echo $kosten[1][2];  // 18  (Nr. 1, dritte Stufe)
echo $kosten[2][4];  // 160 (Nr. 2, fünfte Stufe)
echo $kosten[3][0];  // 20  (Nr. 3, erste Stufe)


>
