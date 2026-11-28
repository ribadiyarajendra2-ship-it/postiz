<?php
require __DIR__ . '/config.php';

$code = trim($_GET['code'] ?? '');
if (!preg_match('/^\d{6}$/', $code)) {
    http_response_code(404);
    $pageTitle = 'Invalid PIN Code - ' . SITE_NAME;
    require __DIR__ . '/includes/header.php';
    echo '<h1>Invalid PIN code</h1><p>PIN code must be 6 digits. <a href="' . base_url() . '/">Try again</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$offices = db()->prepare(
    "SELECT po.*, d.name AS district_name, d.slug AS district_slug, s.name AS state_name, s.slug AS state_slug
     FROM post_offices po
     JOIN districts d ON d.id = po.district_id
     JOIN states s ON s.id = po.state_id
     WHERE po.pincode = ?
     ORDER BY po.office_name"
);
$offices->execute([$code]);
$offices = $offices->fetchAll();

if (!$offices) {
    http_response_code(404);
    $pageTitle = 'PIN Code ' . $code . ' Not Found - ' . SITE_NAME;
    require __DIR__ . '/includes/header.php';
    echo '<h1>PIN code ' . h($code) . ' not found</h1><p>No post office found for this PIN code. <a href="' . base_url() . '/">Search again</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$states = [];
$districts = [];
foreach ($offices as $o) {
    $states[$o['state_name']] = $o['state_slug'];
    $districts[$o['district_name']] = $o['district_slug'];
}

$pageTitle = 'PIN Code ' . $code . ' - Post Offices, ' . implode(', ', array_keys($states)) . ' - ' . SITE_NAME;
$pageDesc  = 'PIN code ' . $code . ' belongs to ' . implode(', ', array_keys($states)) . '. Full list of post offices under PIN code ' . $code . ' with office type and delivery status.';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumb"><a href="<?= base_url() ?>/">Home</a> &rsaquo; PIN Code <?= h($code) ?></nav>

<h1>PIN Code: <?= h($code) ?></h1>
<div class="detail-box">
  <p><strong>State:</strong>
    <?php foreach ($states as $name => $sl): ?><a href="<?= url_state($sl) ?>"><?= h($name) ?></a><?php endforeach; ?>
  </p>
  <p><strong>District:</strong>
    <?php foreach ($districts as $name => $sl): ?><a href="<?= url_district($sl) ?>"><?= h($name) ?></a><?php endforeach; ?>
  </p>
  <p><strong>Total post offices:</strong> <?= count($offices) ?></p>
</div>

<!-- AD SPACE: paste your AdSense code between these comments on the live site
<div class="ad-box">Ad space</div>
-->

<h2>Post Offices under PIN Code <?= h($code) ?></h2>
<table class="data-table">
  <thead>
    <tr>
      <th>Post Office</th>
      <th>Type</th>
      <th>Delivery</th>
      <th>Division</th>
      <th>District</th>
      <th>State</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($offices as $o): ?>
    <tr>
      <td><a href="<?= url_office((int)$o['id'], $o['office_name']) ?>"><?= h($o['office_name']) ?></a></td>
      <td><?= h($o['office_type']) ?></td>
      <td><?= h($o['delivery']) ?></td>
      <td><?= h($o['division']) ?></td>
      <td><a href="<?= url_district($o['district_slug']) ?>"><?= h($o['district_name']) ?></a></td>
      <td><a href="<?= url_state($o['state_slug']) ?>"><?= h($o['state_name']) ?></a></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require __DIR__ . '/includes/footer.php'; ?>
