<?php
$kundenfile = "kunden.txt";
$s = ";";

$servers = [
		"SMALL"  => ["cpu"=>8,  "ram"=>32,  "ssd"=>16,  "used_cpu"=>0, "used_ram"=>0, "used_ssd"=>0],
		"MEDIUM" => ["cpu"=>16, "ram"=>256, "ssd"=>64,  "used_cpu"=>0, "used_ram"=>0, "used_ssd"=>0],
		"BIG"    => ["cpu"=>64, "ram"=>512, "ssd"=>128, "used_cpu"=>0, "used_ram"=>0, "used_ssd"=>0]
];

function val_input($d) {
		return htmlspecialchars(trim($d));
}

function calc_price($cpu,$ram,$ssd) {
		$cpu_p = [1=>5,2=>10,4=>18,8=>30,16=>45];
		$ram_p = [8=>10,16=>20,32=>40,64=>80,128=>160];
		$ssd_p = [2=>20,4=>40,8=>80,16=>160,32=>320];
		return $cpu_p[$cpu] + $ram_p[$ram] + $ssd_p[$ssd];
}

if (isset($_POST["delete"])) {
		$rows = file_exists($kundenfile) ? file($kundenfile) : [];
		unset($rows[(int)$_POST["delete"]]);
		file_put_contents($kundenfile, implode("", $rows));
		header("Location: index1.php");
		exit;
}

$rows = file_exists($kundenfile) ? file($kundenfile) : [];

foreach ($rows as $r) {
		list($f,$c,$r2,$s2,$p,$srv) = array_pad(explode($s, trim($r)), 6, "");
		if ($srv && isset($servers[$srv])) {
				$servers[$srv]["used_cpu"] += (int)$c;
				$servers[$srv]["used_ram"] += (int)$r2;
				$servers[$srv]["used_ssd"] += (int)$s2;
		}
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["firma"])) {

		$firma = val_input($_POST["firma"]);
		$cpu   = (int)$_POST["cpu"];
		$ram   = (int)$_POST["ram"];
		$ssd   = (int)$_POST["ssd"];
		$preis = calc_price($cpu,$ram,$ssd);

		foreach ($servers as $name => $srv) {
				if (
						$srv["used_cpu"] + $cpu <= $srv["cpu"] &&
						$srv["used_ram"] + $ram <= $srv["ram"] &&
						$srv["used_ssd"] + $ssd <= $srv["ssd"]
				) {
						file_put_contents(
								$kundenfile,
								$firma.$s.$cpu.$s.$ram.$s.$ssd.$s.$preis.$s.$name."\n",
								FILE_APPEND
						);
						break;
				}
		}

		header("Location: index1.php");
		exit;
}

$umsatz = 0;

echo "<table>";
echo "<tr>
		<th>Firma</th><th>CPU</th><th>RAM</th>
		<th>SSD</th><th>Preis</th><th>Server</th><th>Aktion</th>
		</tr>";

		foreach ($rows as $i => $r) {
				list($f,$c,$r2,$s2,$p,$srv) = explode($s, trim($r));
				$umsatz += (int)$p;

				echo "<tr class='vm-row'>
						<td><span class='vm-pill'>$f</span></td>
						<td><span class='vm-pill'>$c</span></td>
						<td><span class='vm-pill'>$r2</span></td>
						<td><span class='vm-pill'>$s2</span></td>
						<td><span class='vm-pill'>$p CHF</span></td>
						<td><span class='vm-pill'>$srv</span></td>
						<td>
						<form method='POST'>
						<button name='delete' value='$i' class='delete-btn'>Loeschen</button>
						</form>
						</td>
						</tr>";
		}

		echo "</table>";
		echo "<h3>Gesamtumsatz: $umsatz CHF / Monat</h3>";

		echo "<section class='card'>";
		echo "<h2>Server-Belastung</h2>";

		foreach ($servers as $name => $srv) {

				$cpuP = ($srv["used_cpu"] / $srv["cpu"]) * 100;
				$ramP = ($srv["used_ram"] / $srv["ram"]) * 100;
				$ssdP = ($srv["used_ssd"] / $srv["ssd"]) * 100;

				echo "<h3>$name</h3>";

				echo "CPU {$srv["used_cpu"]} / {$srv["cpu"]}
						<div class='bar'><div class='bar-fill' style='width:{$cpuP}%'></div></div>";

				echo "RAM {$srv["used_ram"]} / {$srv["ram"]}
						<div class='bar'><div class='bar-fill' style='width:{$ramP}%'></div></div>";

				echo "SSD {$srv["used_ssd"]} / {$srv["ssd"]}
						<div class='bar'><div class='bar-fill' style='width:{$ssdP}%'></div></div>";
		}

		echo "</section>";
?>	