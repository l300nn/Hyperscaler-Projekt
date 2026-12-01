<?php
function ladeZeilen(string $name): array
{
    $pfad = __DIR__ . "/txt/" . $name;
    if (!file_exists($pfad)) {
        return [];
    }
    $zeilen = file($pfad, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    return array_map(fn($z) => explode("|", $z), $zeilen);
}

function ladeKosten(): array
{
    $kosten = [];
    foreach (ladeZeilen("Kosten.txt") as $teile) {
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

function ladeServer(): array
{
    $server = [];
    foreach (ladeZeilen("Server.txt") as $teile) {
        $server[(int) $teile[0]] = [
            "CPU" => $teile[1],
            "RAM" => $teile[2],
            "SSD" => $teile[3],
        ];
    }
    return $server;
}

$kosten = ladeKosten();
$server = ladeServer();

echo $kosten[1]["menge1"];   // 5
echo $kosten[2]["menge3"];   // 40
echo $kosten[3]["menge5"];   // 320

echo $server[1]["CPU"];
echo $server[1]["RAM"];
