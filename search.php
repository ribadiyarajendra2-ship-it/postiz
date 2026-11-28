<?php
require __DIR__ . '/config.php';

$q = trim($_GET['q'] ?? '');

// If user typed a 6-digit number, treat it as a PIN code search
if (preg_match('/^\d{6}$/', $q)) {
    header('Location: ' . url_pincode($q), true, 302);
    exit;
}

$pageTitle = 'Search Post Office - ' . SITE_NAME;
$pageDesc  = 'Search any post office in India by name. Find its PIN code, district and state.';

$results = [];
$total = 0;
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 30;

function search_resolve_ids(string $q): array
{
    $like = '%' . $q . '%';
    $d = db()->prepare("SELECT id FROM districts WHERE name LIKE ? LIMIT 100");
    $d->execute([$like]);
    $districtIds = array_column($d->fetchAll(), 'id');

    $s = db()->prepare("SELECT id FROM states WHERE name LIKE ? LIMIT 100");
    $s->execute([$like]);
    $stateIds = array_column($s->fetchAll(), 'id');
    return [$districtIds, $stateIds];
}

function search_build_where(string $q, array $districtIds, array $stateIds): array
{
    $or = [];
    $params = [];

    $words = preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY);
    $hasFullword = false;
    foreach ($words as $w) {
        if (strlen($w) >= 3) { $hasFullword = true; break; }
    }

    if ($hasFullword) {
        // Fast path: FULLTEXT index, prefix matching (sitab -> Sitabuldi)
        $bool = implode(' ', array_map(function ($w) { return $w . '*'; }, $words));
        $or[] = "MATCH(po.office_name) AGAINST(? IN BOOLEAN MODE)";
        $params[] = $bool;
    } else {
        $or[] = "po.office_name LIKE ?";
        $params[] = '%' . $q . '%';
    }

    // PIN code prefix (uses the pincode index)
    if (preg_match('/^\d{1,6}$/', $q)) {
        $or[] = "po.pincode LIKE ?";
        $params[] = $q . '%';
    }

    // District / state matches resolved from their small indexed tables
    if ($districtIds) {
        $or[] = "po.district_id IN (" . implode(',', array_fill(0, count($districtIds), '?')) . ")";
        $params = array_merge($params, $districtIds);
    }
    if ($stateIds) {
        $or[] = "po.state_id IN (" . implode(',', array_fill(0, count($stateIds), '?')) . ")";
        $params = array_merge($params, $stateIds);
    }

    return [implode(' OR ', $or), $params];
}

function search_run(string $where, array $params, int $limit, int $offset): array
{
    $stmt = db()->prepare(
        "SELECT po.id, po.office_name, po.pincode, po.office_type,
                d.name AS district_name, d.slug AS district_slug,
                s.name AS state_name, s.slug AS state_slug
         FROM post_offices po
         JOIN districts d ON d.id = po.district_id
         JOIN states s ON s.id = po.state_id
         WHERE $where
         ORDER BY po.office_name
         LIMIT $limit OFFSET $offset"
    );
    $stmt->execute($params);
    return $stmt->fetchAll();
}

if ($q !== '') {
    [$districtIds, $stateIds] = search_resolve_ids($q);
    [$where, $params] = search_build_where($q, $districtIds, $stateIds);

    $stmt = db()->prepare("SELECT COUNT(*) FROM post_offices po WHERE $where");
    $stmt->execute($params);
    $total = (int)$stmt->fetchColumn();

    $offset = ($page - 1) * $perPage;
    $results = $total > 0 ? search_run($where, $params, $perPage, $offset) : [];

    // Safety net: FULLTEXT does prefix/word matching only. If a user typed a
    // fragment from the middle of a name (e.g. "buldi") and nothing matched,
    // fall back to the old substring search so no valid result is ever missed.
    if ($total === 0) {
        $like = '%' . $q . '%';
        $stmt = db()->prepare("SELECT COUNT(*) FROM post_offices WHERE office_name LIKE ?");
        $stmt->execute([$like]);
        $total = (int)$stmt->fetchColumn();
        if ($total > 0) {
            $results = search_run("po.office_name LIKE ?", [$like], $perPage, $offset);
        }
    }
}

$totalPages = (int)ceil($total / $perPage);

require __DIR__ . '/includes/header.php';
?>

<nav class="breadcrumb"><a href="<?= base_url() ?>/">Home</a> &rsaquo; Search</nav>

<h1>Search Post Office</h1>
<form class="search-form" method="get" action="<?= base_url() ?>/search.php">
  <input type="text" name="q" value="<?= h($q) ?>" placeholder="Type post office name, district or state..." required>
  <button type="submit" class="btn btn-primary">Search</button>
</form>

<?php if ($q !== ''): ?>
<p class="lead"><?= number_format($total) ?> result(s) for &ldquo;<?= h($q) ?>&rdquo;</p>

<?php if ($results): ?>
<table class="data-table">
  <thead>
    <tr><th>Post Office</th><th>PIN Code</th><th>Type</th><th>District</th><th>State</th></tr>
  </thead>
  <tbody>
    <?php foreach ($results as $o): ?>
    <tr>
      <td><a href="<?= url_office((int)$o['id'], $o['office_name']) ?>"><?= h($o['office_name']) ?></a></td>
      <td><a class="pin-link" href="<?= url_pincode($o['pincode']) ?>"><?= h($o['pincode']) ?></a></td>
      <td><?= h($o['office_type']) ?></td>
      <td><a href="<?= url_district($o['district_slug']) ?>"><?= h($o['district_name']) ?></a></td>
      <td><a href="<?= url_state($o['state_slug']) ?>"><?= h($o['state_name']) ?></a></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php if ($totalPages > 1): ?>
<nav class="pagination">
  <?php if ($page > 1): ?>
    <a href="<?= base_url() ?>/search.php?q=<?= urlencode($q) ?>&page=<?= $page - 1 ?>">&laquo; Previous</a>
  <?php endif; ?>
  <span>Page <?= $page ?> of <?= $totalPages ?></span>
  <?php if ($page < $totalPages): ?>
    <a href="<?= base_url() ?>/search.php?q=<?= urlencode($q) ?>&page=<?= $page + 1 ?>">Next &raquo;</a>
  <?php endif; ?>
</nav>
<?php endif; ?>

<?php else: ?>
<p>No post office found. Check the spelling or try a shorter name (for example &ldquo;Sita&rdquo; instead of &ldquo;Sitabuldi&rdquo;).</p>
<?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
