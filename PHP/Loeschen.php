<?php

function gibServerFrei(string $name, int $cpu, int $ram, int $ssd): void
{
    $pfad = __DIR__ . "/txt/Server.txt";
    $zeilen = @file($pfad, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (!$zeilen) {
        return;
    }

    foreach ($zeilen as $i => $zeile) {
        $teile = explode("|", $zeile);

        if (count($teile) != 4 || $teile[0] !== $name) {
            continue;
        }

        $c = max(0, (int) $teile[1] - $cpu);
        $r = max(0, (int) $teile[2] - $ram);
        $s = max(0, (int) $teile[3] - $ssd);

        $zeilen[$i] = "$name|$c|$r|$s";
        file_put_contents($pfad, implode("\n", $zeilen) . "\n", LOCK_EX);
        return;
    }
}

function loescheKunde(int $id): bool
{
    $pfad = __DIR__ . "/txt/Firmen.txt";
    $zeilen = @file($pfad, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (!$zeilen) {
        return false;
    }

    $zeilen = array_values($zeilen);

    if (!isset($zeilen[$id - 1])) {
        return false;
    }

    $teile = explode("|", $zeilen[$id - 1]);
    $cpu = (int) ($teile[1] ?? 0);
    $ram = (int) ($teile[2] ?? 0);
    $ssd = (int) ($teile[3] ?? 0);
    $server = $teile[4] ?? "";

    unset($zeilen[$id - 1]);
    $text = $zeilen ? implode("\n", $zeilen) . "\n" : "";

    if (file_put_contents($pfad, $text, LOCK_EX) === false) {
        return false;
    }

    gibServerFrei($server, $cpu, $ram, $ssd);
    return true;
}

// Nur ausführen, wenn das Löschformular abgeschickt wurde
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);

    if ($id < 1 || !loescheKunde($id)) {
        die("Kunde konnte nicht gelöscht werden.");
    }
}

header("Location: ../index.php");
exit;
