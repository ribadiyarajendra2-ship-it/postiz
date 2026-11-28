<?php
require __DIR__ . '/config.php';

$states = db()->query(
    "SELECT s.id, s.name, s.slug,
            (SELECT COUNT(*) FROM districts d WHERE d.state_id = s.id) AS districts,
            (SELECT COUNT(*) FROM post_offices po WHERE po.state_id = s.id) AS offices
     FROM states s
     ORDER BY s.name"
)->fetchAll();

$pageTitle = 'All States - ' . SITE_NAME;
$pageDesc  = 'Browse PIN codes of all states and union territories of India. Select your state to see districts and post offices.';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumb"><a href="<?= base_url() ?>/">Home</a> &rsaquo; All States</nav>

<h1>All States and Union Territories</h1>
<p class="lead">Select your state to see all districts and PIN codes.</p>

<!-- AD SPACE: paste your AdSense code between these comments on the live site
<div class="ad-box">Ad space</div>
-->

<div class="state-grid">
  <?php foreach ($states as $s): ?>
  <a class="state-card" href="<?= url_state($s['slug']) ?>">
    <span class="state-name"><?= h($s['name']) ?></span>
    <span class="state-count"><?= (int)$s['districts'] ?> districts &middot; <?= number_format((int)$s['offices']) ?> post offices</span>
  </a>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
