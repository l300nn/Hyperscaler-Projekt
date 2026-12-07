<?php
const GROESSEN = [
    "Small"  => ["CPU" => 32,  "RAM" => 256,  "SSD" => 64],
    "Middle" => ["CPU" => 64,  "RAM" => 512,  "SSD" => 128],
    "Big"    => ["CPU" => 128, "RAM" => 1024, "SSD" => 256],
];

// Sucht den kleinsten Server mit genug Platz und rechnet die Bestellung dazu.
// Gibt den Servernamen zurück oder null, wenn nirgends Platz ist.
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
    $cpu = (int) ($_POST["cpu"] ?? 0);
    $ram = (int) ($_POST["ram"] ?? 0);
    $ssd = (int) ($_POST["speicher"] ?? 0);

    if (
        !in_array($cpu, [1, 2, 4, 8, 16], true) ||
        !in_array($ram, [8, 16, 32, 64, 128], true) ||
        !in_array($ssd, [2, 4, 8, 16, 32], true)
    ) {
        die("Ungültige Eingabe.");
    }

    if (speichereServer($cpu, $ram, $ssd) === null) {
        die("Kein passender Server frei.");
    }

    header("Location: ../index.php");
    exit;
}
