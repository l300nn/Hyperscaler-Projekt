<?php
const GROESSEN = [
    "Small"  => ["CPU" => 32,  "RAM" => 256,  "SSD" => 64],
    "Middle" => ["CPU" => 64,  "RAM" => 512,  "SSD" => 128],
    "Big"    => ["CPU" => 128, "RAM" => 1024, "SSD" => 256],
];

function speichereName(string $name, int $cpu, int $ram, int $ssd, string $server): bool
{
    $pfad = __DIR__ . "/txt/Firmen.txt";

    $name = trim($name);
    $name = str_replace(["\r", "\n", "|"], " ", $name);

    if ($name === "" || mb_strlen($name) > 100) {
        return false;
    }

    $anfang = "";
    if (is_file($pfad) && filesize($pfad) > 0) {
        $fp = fopen($pfad, "rb");
        fseek($fp, -1, SEEK_END);
        $letztes = fgetc($fp);
        fclose($fp);
        if ($letztes !== "\n") {
            $anfang = PHP_EOL;
        }
    }

    $zeile = "$name|$cpu|$ram|$ssd|$server";
    $ok = file_put_contents($pfad, $anfang . $zeile . PHP_EOL, FILE_APPEND | LOCK_EX);

    return $ok !== false;
}


function speichereServer(int $cpu, int $ram, int $ssd): ?string
{
    $pfad = __DIR__ . "/txt/Server.txt";
    $zeilen = @file($pfad, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (!$zeilen) {
        return null;
    }

    foreach (GROESSEN as $name => $max) {
        foreach ($zeilen as $i => $zeile) {
            $teile = explode("|", $zeile);

            if (count($teile) != 4 || $teile[0] !== $name) {
                continue;
            }

            $neuCpu = (int) $teile[1] + $cpu;
            $neuRam = (int) $teile[2] + $ram;
            $neuSsd = (int) $teile[3] + $ssd;

            // Passt nicht mehr? Dann nächste Server-Grösse probieren.
            if ($neuCpu > $max["CPU"] || $neuRam > $max["RAM"] || $neuSsd > $max["SSD"]) {
                break;
            }

            $zeilen[$i] = "$name|$neuCpu|$neuRam|$neuSsd";
            $ok = file_put_contents($pfad, implode("\n", $zeilen) . "\n", LOCK_EX);

            return $ok === false ? null : $name;
        }
    }

    return null;
}

// Nur ausführen, wenn das Formular diese Datei direkt aufruft
if (basename($_SERVER["SCRIPT_FILENAME"]) === "Speichern.php" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["Kundenname"] ?? "";
    $cpu = (int) ($_POST["cpu"] ?? 0);
    $ram = (int) ($_POST["ram"] ?? 0);
    $ssd = (int) ($_POST["speicher"] ?? 0);

    if (trim($name) === "" || mb_strlen(trim($name)) > 100) {
        die("Bitte einen gültigen Namen eingeben.");
    }

    if (
        !in_array($cpu, [1, 2, 4, 8, 16], true) ||
        !in_array($ram, [8, 16, 32, 64, 128], true) ||
        !in_array($ssd, [2, 4, 8, 16, 32], true)
    ) {
        die("Ungültige Eingabe.");
    }

    $server = speichereServer($cpu, $ram, $ssd);
    if ($server === null) {
        die("Kein passender Server frei.");
    }

    // Name erst speichern, wenn die Bestellung erfolgreich war
    if (!speichereName($name, $cpu, $ram, $ssd, $server)) {
        die("Name konnte nicht gespeichert werden.");
    }

    header("Location: ../index.php");
    exit;
}
