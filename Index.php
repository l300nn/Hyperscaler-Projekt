<?php
require_once __DIR__ . "/PHP/Lesen.php";
require_once __DIR__ . "/PHP/Speichern.php";

$kosten = ladeKosten();
$server = ladeServer();
?>

<!DOCTYPE html>
<html lang="de">

<head>
  <title>UltraCloud</title>
  <meta charset="utf-8">
  <link rel="stylesheet" type="text/css" href="/CSS/style.css">
</head>

<body>
  <header>
    <div id="logo">
      <h1>UltraCloud</h1>
    </div>
  </header>
  <main>

    <div id="neuerkunde">
      <h3>Neuer Kunde</h3>
      <h3>Kundennamen..</h3>
      <h1>Server: (BIG)</h1>
      <h1>CHF .... / Monat</h1>
    </div>

    <div id="server">
      <?php foreach ($server as $id => $daten) { ?>

        <a>Server <?php echo $id; ?></a>
        <br>

        <a>CPU <?php echo $daten["CPU"]; ?></a>
        <br>

        <a>RAM <?php echo $daten["RAM"]; ?></a>
        <br>

        <a>SSD <?php echo $daten["SSD"]; ?></a>
        <br><br>

      <?php } ?>
    </div>

    <div id="neuerkunde">

    </div>
    
    <div id="umsatz">
      <h3>Umsatz</h3>
      <table>
        <tbody>
          <tr>
            <th>Nr.</th>
            <th>Kunde</th>
            <th>Server</th>
            <th>CPU</th>
            <th>RAM[GB]</th>
            <th>SSD[TB]</th>
            <th>Umsatz / Monat</th>
          </tr>
          <tr>
            <td>1</td>
          </tr>
          <tr>
            <td>2</td>
          </tr>
          <tr>
            <td>3</td>
          </tr>
        </tbody>
      </table>

    </div>
    <div id="kundeerstellen">

      <h3>Prozessoren (CPU) [Anzahl Cores]</h3>

      <form id="kundenform" method="POST" action="/PHP/Lesen.php">

        <div id="NeuerKunde">
          <input type="text" name="Kundenname" placeholder="Kundename" required="">
        </div>

        <div id="cpuauswahl" class="auswahl">

          <input type="radio" id="cpu1" name="cpu" value="1" required>
          <label for="cpu1">1 (
            <?php echo $kosten[1]["menge1"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="cpu2" name="cpu" value="2" required>
          <label for="cpu2">2 (
            <?php echo $kosten[1]["menge2"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="cpu4" name="cpu" value="4" required>
          <label for="cpu4">4 (
            <?php echo $kosten[1]["menge3"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="cpu8" name="cpu" value="8" required>
          <label for="cpu8">8 (
            <?php echo $kosten[1]["menge4"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="cpu16" name="cpu" value="16" required>
          <label for="cpu16">16 (
            <?php echo $kosten[1]["menge5"]; ?> CHF)
          </label>
        </div>

        <h3>Arbeitsspeicher (RAM) [GB]</h3>

        <div id="ramauswahl" class="auswahl">
          <input type="radio" id="ram8" name="ram" value="8" required>
          <label for="ram8">8 (
            <?php echo $kosten[2]["menge1"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="ram16" name="ram" value="16" required>
          <label for="ram16">16 (
            <?php echo $kosten[2]["menge2"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="ram32" name="ram" value="32" required>
          <label for="ram32">32 (
            <?php echo $kosten[2]["menge3"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="ram64" name="ram" value="64" required>
          <label for="ram64">64 (
            <?php echo $kosten[2]["menge4"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="ram128" name="ram" value="128" required>
          <label for="ram128">128 (
            <?php echo $kosten[2]["menge5"]; ?> CHF)
          </label>
        </div>

        <h3>Speicherplatz (SSD) [TB]</h3>

        <div id="speicherauswahl" class="auswahl">

          <input type="radio" id="speicher2" name="speicher" value="2" required>
          <label for="speicher2">2 (
            <?php echo $kosten[3]["menge1"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="speicher4" name="speicher" value="4" required>
          <label for="speicher4">4 (
            <?php echo $kosten[3]["menge2"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="speicher8" name="speicher" value="8" required>
          <label for="speicher8">8 (
            <?php echo $kosten[3]["menge3"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="speicher16" name="speicher" value="16" required>
          <label for="speicher16">16 (
            <?php echo $kosten[3]["menge4"]; ?> CHF)
          </label>
          <br>

          <input type="radio" id="speicher32" name="speicher" value="32" required>
          <label for="speicher32">32 (
            <?php echo $kosten[3]["menge5"]; ?> CHF)
          </label>
        </div>

        <input type="submit" value="Provisionieren" placeholder="Provisionieren">

      </form>
    </div>
    <div id="kundenloeschen">

    </div>
  </main>
</body>

</html>
