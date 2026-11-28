<?php
require __DIR__ . '/config.php';

$slug = trim($_GET['slug'] ?? '');
$district = db()->prepare(
    "SELECT d.*, s.name AS state_name, s.slug AS state_slug
     FROM districts d
     JOIN states s ON s.id = d.state_id
     WHERE d.slug = ?"
);
$district->execute([$slug]);
$district = $district->fetch();

if (!$district) {
    http_response_code(404);
    $pageTitle = 'District Not Found - ' . SITE_NAME;
    require __DIR__ . '/includes/header.php';
    echo '<h1>District not found</h1><p><a href="' . base_url() . '/states.php">Browse all states</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$perPage = 100;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;
$f = trim($_GET['f'] ?? '');

$where = "district_id = ?";
$params = [$district['id']];
if ($f !== '') {
    $where .= " AND office_name LIKE ?";
    $params[] = '%' . $f . '%';
}

$total = db()->prepare("SELECT COUNT(*) FROM post_offices WHERE $where");
$total->execute($params);
$total = (int)$total->fetchColumn();

$totalAll = db()->prepare("SELECT COUNT(*) FROM post_offices WHERE district_id = ?");
$totalAll->execute([$district['id']]);
$totalAll = (int)$totalAll->fetchColumn();

$pincodeCount = db()->prepare("SELECT COUNT(DISTINCT pincode) FROM post_offices WHERE district_id = ?");
$pincodeCount->execute([$district['id']]);
$pincodeCount = (int)$pincodeCount->fetchColumn();

$offices = db()->prepare(
    "SELECT id, office_name, pincode, office_type, delivery
     FROM post_offices
     WHERE $where
     ORDER BY office_name
     LIMIT $perPage OFFSET $offset"
);
$offices->execute($params);
$offices = $offices->fetchAll();

$totalPages = (int)ceil($total / $perPage);

$pageTitle = $district['name'] . ' PIN Code List - ' . $district['state_name'] . ' - ' . SITE_NAME;
$pageDesc  = 'Complete list of ' . $total . ' post offices and ' . $pincodeCount . ' PIN codes in ' . $district['name'] . ' district, ' . $district['state_name'] . '.';
require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumb">
  <a href="<?= base_url() ?>/">Home</a> &rsaquo;
  <a href="<?= url_state($district['state_slug']) ?>"><?= h($district['state_name']) ?></a> &rsaquo;
  <?= h($district['name']) ?>
</nav>

<h1><?= h($district['name']) ?> District PIN Codes</h1>
<p class="lead"><?= h($district['state_name']) ?> &middot; <?= number_format($totalAll) ?> post offices &middot; <?= number_format($pincodeCount) ?> PIN codes</p>

<?php if ($f !== ''): ?>
<p class="lead">Showing <?= number_format($total) ?> result(s) matching &ldquo;<?= h($f) ?>&rdquo;. <a href="<?= url_district($district['slug']) ?>">Clear search</a></p>
<?php endif; ?>

<!-- AD SPACE: paste your AdSense code between these comments on the live site
<div class="ad-box">Ad space</div>
-->

<div class="filter-box">
  <input type="text" id="filter" data-district="<?= h($district['slug']) ?>" value="<?= h($f) ?>" placeholder="Search by office name in this district (e.g. Sitabuldi)..." class="filter-input">
</div>

<table class="data-table" id="office-table">
  <thead>
    <tr>
      <th>Post Office</th>
      <th>PIN Code</th>
      <th>Type</th>
      <th>Delivery</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($offices as $o): ?>
    <tr>
      <td><a href="<?= url_office((int)$o['id'], $o['office_name']) ?>"><?= h($o['office_name']) ?></a></td>
      <td><a class="pin-link" href="<?= url_pincode($o['pincode']) ?>"><?= h($o['pincode']) ?></a></td>
      <td><?= h($o['office_type']) ?></td>
      <td><?= h($o['delivery']) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php
$fsep = $f !== '' ? '&f=' . urlencode($f) : '';
$totalPages = (int)ceil($total / $perPage);
?>
<?php if ($totalPages > 1): ?>
<nav class="pagination">
  <?php if ($page > 1): ?>
    <a href="<?= url_district($district['slug']) ?>?page=<?= $page - 1 ?><?= $fsep ?>">&laquo; Previous</a>
  <?php endif; ?>
  <span>Page <?= $page ?> of <?= $totalPages ?></span>
  <?php if ($page < $totalPages): ?>
    <a href="<?= url_district($district['slug']) ?>?page=<?= $page + 1 ?><?= $fsep ?>">Next &raquo;</a>
  <?php endif; ?>
</nav>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
