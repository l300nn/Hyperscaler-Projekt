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
        $server[$teile[0]] = [
            "CPU" => $teile[1],
            "RAM" => $teile[2],
            "SSD" => $teile[3],
        ];
    }
    return $server;
}

function ladeKunden(): array
{
    $kunden = [];
    $id = 1;
    foreach (ladeZeilen("Firmen.txt") as $teile) {
        $kunden[$id++] = [
            "name"   => $teile[0],
            "cpu"    => (int) ($teile[1] ?? 0),
            "ram"    => (int) ($teile[2] ?? 0),
            "ssd"    => (int) ($teile[3] ?? 0),
            "server" => $teile[4] ?? "",
        ];
    }
    return $kunden;
}

const CPU_STUFEN = [1 => "menge1", 2 => "menge2", 4 => "menge3", 8 => "menge4", 16 => "menge5"];
const RAM_STUFEN = [8 => "menge1", 16 => "menge2", 32 => "menge3", 64 => "menge4", 128 => "menge5"];
const SSD_STUFEN = [2 => "menge1", 4 => "menge2", 8 => "menge3", 16 => "menge4", 32 => "menge5"];

function berechneKosten(array $kosten, int $cpu, int $ram, int $ssd): float
{
    $summe = 0.0;
    $summe += (float) ($kosten[1][CPU_STUFEN[$cpu] ?? ""] ?? 0);
    $summe += (float) ($kosten[2][RAM_STUFEN[$ram] ?? ""] ?? 0);
    $summe += (float) ($kosten[3][SSD_STUFEN[$ssd] ?? ""] ?? 0);
    return $summe;
}
