<?php
require __DIR__ . '/config.php';

$id = (int)($_GET['id'] ?? 0);
$office = db()->prepare(
    "SELECT po.*, d.name AS district_name, d.slug AS district_slug, s.name AS state_name, s.slug AS state_slug
     FROM post_offices po
     JOIN districts d ON d.id = po.district_id
     JOIN states s ON s.id = po.state_id
     WHERE po.id = ?"
);
$office->execute([$id]);
$office = $office->fetch();

if (!$office) {
    http_response_code(404);
    $pageTitle = 'Post Office Not Found - ' . SITE_NAME;
    require __DIR__ . '/includes/header.php';
    echo '<h1>Post office not found</h1><p><a href="' . base_url() . '/">Search again</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$samePincode = db()->prepare(
    "SELECT id, office_name, office_type
     FROM post_offices
     WHERE pincode = ? AND id <> ?
     ORDER BY office_name
     LIMIT 15"
);
$samePincode->execute([$office['pincode'], $office['id']]);
$samePincode = $samePincode->fetchAll();

$pageTitle = $office['office_name'] . ' Post Office, PIN Code ' . $office['pincode'] . ' - ' . $office['district_name'] . ', ' . $office['state_name'];
$pageDesc  = $office['office_name'] . ' post office PIN code is ' . $office['pincode'] . '. Office type ' . $office['office_type'] . ', ' . $office['delivery'] . ', ' . $office['division'] . ' division, ' . $office['circle'] . '.';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumb">
  <a href="<?= base_url() ?>/">Home</a> &rsaquo;
  <a href="<?= url_state($office['state_slug']) ?>"><?= h($office['state_name']) ?></a> &rsaquo;
  <a href="<?= url_district($office['district_slug']) ?>"><?= h($office['district_name']) ?></a> &rsaquo;
  <?= h($office['office_name']) ?>
</nav>

<h1><?= h($office['office_name']) ?></h1>
<p class="lead">Post office details, PIN code <?= h($office['pincode']) ?></p>

<!-- AD SPACE: paste your AdSense code between these comments on the live site
<div class="ad-box">Ad space</div>
-->

<div class="detail-box">
  <table class="detail-table">
    <tr><th>Post Office Name</th><td><?= h($office['office_name']) ?></td></tr>
    <tr><th>PIN Code</th><td><a href="<?= url_pincode($office['pincode']) ?>"><?= h($office['pincode']) ?></a></td></tr>
    <tr><th>Office Type</th><td><?= h($office['office_type']) ?></td></tr>
    <tr><th>Delivery Status</th><td><?= h($office['delivery']) ?></td></tr>
    <tr><th>Division</th><td><?= h($office['division']) ?></td></tr>
    <tr><th>Region</th><td><?= h($office['region']) ?></td></tr>
    <tr><th>Circle</th><td><?= h($office['circle']) ?></td></tr>
    <tr><th>District</th><td><a href="<?= url_district($office['district_slug']) ?>"><?= h($office['district_name']) ?></a></td></tr>
    <tr><th>State</th><td><a href="<?= url_state($office['state_slug']) ?>"><?= h($office['state_name']) ?></a></td></tr>
    <?php if ($office['latitude'] !== null): ?>
    <tr><th>Location</th><td><?= h($office['latitude']) ?>, <?= h($office['longitude']) ?></td></tr>
    <?php endif; ?>
  </table>
</div>

<?php if ($samePincode): ?>
<h2>Other Post Offices with the Same PIN Code (<?= h($office['pincode']) ?>)</h2>
<ul class="link-list">
  <?php foreach ($samePincode as $o): ?>
  <li>
    <a href="<?= url_office((int)$o['id'], $o['office_name']) ?>"><?= h($o['office_name']) ?></a>
    <span class="muted">(<?= h($o['office_type']) ?>)</span>
  </li>
  <?php endforeach; ?>
</ul>
<p><a href="<?= url_pincode($office['pincode']) ?>">View all post offices with PIN code <?= h($office['pincode']) ?> &raquo;</a></p>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
