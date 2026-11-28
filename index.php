<?php
require __DIR__ . '/config.php';

$states = db()->query(
    "SELECT s.id, s.name, s.slug, COUNT(po.id) AS offices
     FROM states s
     LEFT JOIN post_offices po ON po.state_id = s.id
     GROUP BY s.id
     ORDER BY s.name"
)->fetchAll();

$pageTitle = SITE_NAME . ' - Find PIN Code of any Post Office in India';
$pageDesc  = 'Find PIN code of any village, city or post office in India. Search by 6-digit PIN code, by state, district or post office name.';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <h1>Find PIN Code of any Post Office, Village or City in India</h1>
  <p class="hero-sub">Search from <?= number_format(157126) ?> post offices across 36 states and union territories.</p>

  <div class="hero-search">
    <form class="pincode-form" onsubmit="return goPincode(this);">
      <label for="pc" class="visually-hidden">Enter PIN code</label>
      <input type="text" id="pc" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit PIN code, e.g. 440001" required>
      <button type="submit" class="btn btn-primary">Find PIN Code</button>
    </form>
    <form class="office-form" action="<?= base_url() ?>/search.php" method="get">
      <label for="oq" class="visually-hidden">Search post office</label>
      <input type="text" id="oq" name="q" placeholder="Or search by post office name, e.g. Sitabuldi" required>
      <button type="submit" class="btn btn-secondary">Search Office</button>
    </form>
  </div>

  <div class="dropdown-search">
    <p class="dropdown-title">Or select from the list</p>
    <div class="dropdown-row">
      <select id="sel-state" class="sel">
        <option value="">-- Select State --</option>
        <?php foreach ($states as $s): ?>
        <option value="<?= (int)$s['id'] ?>"><?= h($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="sel-district" class="sel" disabled>
        <option value="">-- Select District --</option>
      </select>
      <select id="sel-office" class="sel" disabled>
        <option value="">-- Select Post Office --</option>
      </select>
      <button type="button" id="btn-go-office" class="btn btn-primary" disabled>Show Details</button>
    </div>
  </div>
</section>

<!-- AD SPACE: paste your AdSense code between these comments on the live site
<div class="ad-box">Ad space</div>
-->

<section class="states-section">
  <h2>Browse by State</h2>
  <div class="state-grid">
    <?php foreach ($states as $s): ?>
    <a class="state-card" href="<?= url_state($s['slug']) ?>">
      <span class="state-name"><?= h($s['name']) ?></span>
      <span class="state-count"><?= number_format((int)$s['offices']) ?> post offices</span>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="info-section">
  <h2>What is a PIN Code?</h2>
  <p>A PIN code (Postal Index Number) is a 6-digit code used by India Post to identify a post office and the area it serves. India is divided into 9 PIN regions.</p>
  <ul class="info-list">
    <li><strong>First digit</strong> &ndash; region (e.g. 4 = Maharashtra, Goa, Madhya Pradesh, Chhattisgarh region)</li>
    <li><strong>First 2 digits</strong> &ndash; sub-region (postal circle)</li>
    <li><strong>First 3 digits</strong> &ndash; sorting / revenue district</li>
    <li><strong>Last 3 digits</strong> &ndash; the specific post office</li>
  </ul>
  <h3>How to find a PIN code on this site</h3>
  <ol class="info-list">
    <li>Type the 6-digit PIN code in the box above, or</li>
    <li>Choose State &rarr; District &rarr; Post Office from the dropdowns, or</li>
    <li>Type a post office or village name in the search box.</li>
  </ol>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
