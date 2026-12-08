<?php
require_once "db.php";
$occasions = ["College", "Office", "Party", "Wedding", "Casual", "Date"];
$seasons = ["Summer", "Winter", "Rainy", "All Season"];
$styles = ["Western", "Traditional", "Formal", "Indo-Western", "Any Style"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StyleMate | Dress Suggestions</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">Style<span>Mate</span></a>
  <nav><a href="#finder">Find an Outfit</a><a href="#about">About</a></nav>
</header>

<main>
  <section class="hero">
    <div class="hero-copy">
      <p class="eyebrow">YOUR STYLE, YOUR WAY</p>
      <h1>What should<br>you wear today?</h1>
      <p class="hero-text">Find outfit inspiration for every occasion. Choose your preferences and discover a look that matches your mood.</p>
      <a class="primary-btn" href="#finder">Find my outfit</a>
    </div>
    <div class="hero-art" aria-label="Fashion inspiration illustration">
      <div class="art-circle"></div>
      <div class="art-card card-one"><span>✦</span><b>Everyday<br>confidence</b></div>
      <div class="art-card card-two"><span>♡</span><b>Made for<br>your moment</b></div>
      <div class="fashion-mark">SM</div>
    </div>
  </section>

  <section class="finder-section" id="finder">
    <div class="section-heading">
      <p class="eyebrow">LET'S STYLE YOU</p>
      <h2>Find your perfect outfit</h2>
      <p>No account needed. Just choose and explore.</p>
    </div>
    <form id="styleForm" class="filter-box">
      <label>Who are you shopping for?
        <select name="gender">
          <option value="Any">Any</option><option value="Women">Women</option><option value="Men">Men</option>
        </select>
      </label>
      <label>What's the occasion?
        <select name="occasion" required>
          <option value="">Select occasion</option>
          <?php foreach ($occasions as $item): ?><option><?= htmlspecialchars($item) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Which season?
        <select name="season" required>
          <option value="">Select season</option>
          <?php foreach ($seasons as $item): ?><option><?= htmlspecialchars($item) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Choose your style
        <select name="style" required>
          <?php foreach ($styles as $item): ?><option><?= htmlspecialchars($item) ?></option><?php endforeach; ?>
        </select>
      </label>
      <button class="primary-btn submit-btn" type="submit">Get outfit suggestions <span>→</span></button>
    </form>
    <div id="results" class="results" aria-live="polite">
      <div class="empty-state"><div class="hanger">♧</div><h3>Your next look starts here</h3><p>Select your preferences above to see outfit ideas.</p></div>
    </div>
  </section>

  <section class="about" id="about">
    <p class="eyebrow">STYLE MADE SIMPLE</p>
    <h2>Less time deciding.<br><span>More time shining.</span></h2>
    <p>StyleMate gives you quick outfit inspiration based on your occasion, season and preferred style — without registration or login.</p>
  </section>
</main>
<footer><a class="brand" href="#">Style<span>Mate</span></a><p>Find a look that feels like you.</p><small>© <?= date("Y") ?> StyleMate. Mini Project.</small></footer>
<script src="script.js"></script>
</body>
</html>
