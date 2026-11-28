<?php
require __DIR__ . '/config.php';

$slug = trim($_GET['slug'] ?? '');
$state = db()->prepare("SELECT * FROM states WHERE slug = ?");
$state->execute([$slug]);
$state = $state->fetch();

if (!$state) {
    http_response_code(404);
    $pageTitle = 'State Not Found - ' . SITE_NAME;
    require __DIR__ . '/includes/header.php';
    echo '<h1>State not found</h1><p><a href="' . base_url() . '/states.php">Browse all states</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$districts = db()->prepare(
    "SELECT d.name, d.slug, COUNT(po.id) AS offices
     FROM districts d
     LEFT JOIN post_offices po ON po.district_id = d.id
     WHERE d.state_id = ?
     GROUP BY d.id
     ORDER BY d.name"
);
$districts->execute([$state['id']]);
$districts = $districts->fetchAll();

$totalOffices = db()->prepare("SELECT COUNT(*) FROM post_offices WHERE state_id = ?");
$totalOffices->execute([$state['id']]);
$totalOffices = (int)$totalOffices->fetchColumn();

$pageTitle = 'PIN Codes of ' . $state['name'] . ' - ' . SITE_NAME;
$pageDesc  = 'List of all districts and PIN codes in ' . $state['name'] . '. Select your district to find your post office PIN code.';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumb"><a href="<?= base_url() ?>/">Home</a> &rsaquo; <a href="<?= base_url() ?>/states.php">All States</a> &rsaquo; <?= h($state['name']) ?></nav>

<h1><?= h($state['name']) ?> PIN Codes</h1>
<p class="lead"><?= count($districts) ?> districts &middot; <?= number_format($totalOffices) ?> post offices</p>

<!-- AD SPACE: paste your AdSense code between these comments on the live site
<div class="ad-box">Ad space</div>
-->

<h2>Districts of <?= h($state['name']) ?></h2>
<div class="state-grid">
  <?php foreach ($districts as $d): ?>
  <a class="state-card" href="<?= url_district($d['slug']) ?>">
    <span class="state-name"><?= h($d['name']) ?></span>
    <span class="state-count"><?= number_format((int)$d['offices']) ?> post offices</span>
  </a>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
