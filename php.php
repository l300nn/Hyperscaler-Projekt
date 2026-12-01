<?php
function ladeKosten(): array {
    $kosten = [];
    foreach (ladeZeilen("txt/Kosten.txt") as $teile) {
        $kosten[(int) $teile[0]] = [
            "menge1" => (int) $teile[1],
            "menge2" => (int) $teile[2],
            "menge3" => (int) $teile[3],
            "menge4" => (int) $teile[4],
            "menge5" => (int) $teile[5],
        ];
    }
    return $kosten;
}

function ladeServer(): array {
    $Server = [];
    foreach (ladeZeilen("txt/Server.txt") as $teile) {
        $Server[(int) $teile[0]] = [
            "CPU"  => $teile[1],
            "RAM"   => $teile[2],
            "SSD" => $teile[3],
        ];
    }
    return $Server;
}
$kosten = ladeKosten();
$Server = ladeServer();

echo $kosten[1]["menge1"];   // 5
echo $kosten[2]["menge3"];   // 40
echo $kosten[3]["menge5"];   // 320

echo $Server[1]["CPU"];     
echo $Server[1]["RAM"];
>
