<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UltraCloud – VM Verwaltung</title>
  <link rel="stylesheet" href="ultracloud.css">

  <script>
    function updatePrice() {
      let sum = 0;
      document.querySelectorAll('input[type="radio"]:checked').forEach(r => {
        let price = r.nextElementSibling.innerText.match(/(\d+) CHF/);
        if (price) sum += parseInt(price[1]);
      });

      if (sum > 0) {
        document.getElementById("price-value").innerText = sum + " CHF / Monat";
        document.getElementById("price-box").style.display = "block";
      }
    }
  </script>
</head>
<body>

<header>
  <h1>UltraCloud – VM Provisionierung</h1>
</header>

<main>

<section class="card">
  <h2>Virtuelle Maschine erstellen</h2>

  <form method="POST" action="ultracloud1.php">
    <h3>Firmenname</h3>
    <input type="text" name="firma" required>

    <h3>CPU</h3>
    <div class="option-group" onclick="updatePrice()">
      <label><input type="radio" name="cpu" value="1" required><div class="option-card">1 Core<br>5 CHF</div></label>
      <label><input type="radio" name="cpu" value="2"><div class="option-card">2 Cores<br>10 CHF</div></label>
      <label><input type="radio" name="cpu" value="4"><div class="option-card">4 Cores<br>18 CHF</div></label>
      <label><input type="radio" name="cpu" value="8"><div class="option-card">8 Cores<br>30 CHF</div></label>
      <label><input type="radio" name="cpu" value="16"><div class="option-card">16 Cores<br>45 CHF</div></label>
    </div>

    <h3>RAM</h3>
    <div class="option-group" onclick="updatePrice()">
      <label><input type="radio" name="ram" value="8" required><div class="option-card">8 GB<br>10 CHF</div></label>
      <label><input type="radio" name="ram" value="16"><div class="option-card">16 GB<br>20 CHF</div></label>
      <label><input type="radio" name="ram" value="32"><div class="option-card">32 GB<br>40 CHF</div></label>
      <label><input type="radio" name="ram" value="64"><div class="option-card">64 GB<br>80 CHF</div></label>
      <label><input type="radio" name="ram" value="128"><div class="option-card">128 GB<br>160 CHF</div></label>
    </div>

    <h3>SSD</h3>
    <div class="option-group" onclick="updatePrice()">
      <label><input type="radio" name="ssd" value="2" required><div class="option-card">2 TB<br>20 CHF</div></label>
      <label><input type="radio" name="ssd" value="4"><div class="option-card">4 TB<br>40 CHF</div></label>
      <label><input type="radio" name="ssd" value="8"><div class="option-card">8 TB<br>80 CHF</div></label>
      <label><input type="radio" name="ssd" value="16"><div class="option-card">16 TB<br>160 CHF</div></label>
      <label><input type="radio" name="ssd" value="32"><div class="option-card">32 TB<br>320 CHF</div></label>
    </div>

    <div id="price-box" class="price-box">
      Preis: <span id="price-value"></span>
    </div>

    <button type="submit">VM erstellen</button>
  </form>
</section>

<section class="card">
  <h2>Aktive virtuelle Maschinen</h2>
  <?php include "ultracloud1.php"; ?>
</section>

</main>
</body>
</html>
