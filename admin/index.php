<?php
require __DIR__ . '/auth.php';
admin_require_login();

$msg = '';
$err = '';

// ---------- Handle POST actions ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $officeName = trim($_POST['office_name'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');
        $officeType = trim($_POST['office_type'] ?? '');
        $delivery = trim($_POST['delivery'] ?? '');
        $division = trim($_POST['division'] ?? '');
        $region = trim($_POST['region'] ?? '');
        $circle = trim($_POST['circle'] ?? '');
        $districtId = (int)($_POST['district_id'] ?? 0);

        if ($officeName === '' || !preg_match('/^\d{6}$/', $pincode) || $districtId < 1) {
            $err = 'Post office name, a valid 6-digit PIN code and a district are required.';
        } else {
            if ($id > 0) {
                $stmt = db()->prepare(
                    "UPDATE post_offices SET office_name=?, pincode=?, office_type=?, delivery=?, division=?, region=?, circle=?, district_id=? WHERE id=?"
                );
                $stmt->execute([$officeName, $pincode, $officeType, $delivery, $division, $region, $circle, $districtId, $id]);
                $msg = 'Post office updated.';
            } else {
                $stateId = db()->prepare("SELECT state_id FROM districts WHERE id = ?");
                $stateId->execute([$districtId]);
                $stateId = (int)$stateId->fetchColumn();
                $stmt = db()->prepare(
                    "INSERT INTO post_offices (office_name, pincode, office_type, delivery, division, region, circle, district_id, state_id)
                     VALUES (?,?,?,?,?,?,?,?,?)"
                );
                $stmt->execute([$officeName, $pincode, $officeType, $delivery, $division, $region, $circle, $districtId, $stateId]);
                $msg = 'Post office added.';
            }
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            db()->prepare("DELETE FROM post_offices WHERE id = ?")->execute([$id]);
            $msg = 'Post office deleted.';
        }
    }

    if ($action === 'password') {
        $old = (string)($_POST['old_password'] ?? '');
        $new = (string)($_POST['new_password'] ?? '');
        $stmt = db()->prepare("SELECT password_hash FROM admin_users WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        $hash = $stmt->fetchColumn();
        if (!password_verify($old, $hash)) {
            $err = 'Current password is wrong.';
        } elseif (strlen($new) < 6) {
            $err = 'New password must be at least 6 characters.';
        } else {
            db()->prepare("UPDATE admin_users SET password_hash = ? WHERE id = ?")
                ->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
            $msg = 'Password changed.';
        }
    }
}

// ---------- Stats ----------
$stats = [
    'offices' => (int)db()->query("SELECT COUNT(*) FROM post_offices")->fetchColumn(),
    'pincodes' => (int)db()->query("SELECT COUNT(DISTINCT pincode) FROM post_offices")->fetchColumn(),
    'states' => (int)db()->query("SELECT COUNT(*) FROM states")->fetchColumn(),
    'districts' => (int)db()->query("SELECT COUNT(*) FROM districts")->fetchColumn(),
];

$states = db()->query("SELECT id, name FROM states ORDER BY name")->fetchAll();

// ---------- Search / list ----------
$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 25;
$rows = [];
$total = 0;

if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = db()->prepare(
        "SELECT COUNT(*) FROM post_offices po
         JOIN districts d ON d.id = po.district_id
         JOIN states s ON s.id = po.state_id
         WHERE po.office_name LIKE ? OR po.pincode LIKE ? OR d.name LIKE ?"
    );
    $stmt->execute([$like, $like, $like]);
    $total = (int)$stmt->fetchColumn();

    $offset = ($page - 1) * $perPage;
    $stmt = db()->prepare(
        "SELECT po.*, d.name AS district_name, s.name AS state_name
         FROM post_offices po
         JOIN districts d ON d.id = po.district_id
         JOIN states s ON s.id = po.state_id
         WHERE po.office_name LIKE ? OR po.pincode LIKE ? OR d.name LIKE ?
         ORDER BY po.office_name
         LIMIT $perPage OFFSET $offset"
    );
    $stmt->execute([$like, $like, $like]);
    $rows = $stmt->fetchAll();
}
$totalPages = (int)ceil($total / $perPage);

// ---------- Edit / Add ----------
$editOffice = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare(
        "SELECT po.*, d.state_id, d.name AS district_name FROM post_offices po
         JOIN districts d ON d.id = po.district_id WHERE po.id = ?"
    );
    $stmt->execute([(int)$_GET['edit']]);
    $editOffice = $stmt->fetch();
}

admin_header('Dashboard');
?>

<?php if ($msg): ?><p class="ok-msg"><?= h($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="error-msg"><?= h($err) ?></p><?php endif; ?>

<h1>Admin Dashboard</h1>

<div class="stat-row">
  <div class="stat-card"><span class="stat-num"><?= number_format($stats['offices']) ?></span><span class="stat-label">Post Offices</span></div>
  <div class="stat-card"><span class="stat-num"><?= number_format($stats['pincodes']) ?></span><span class="stat-label">PIN Codes</span></div>
  <div class="stat-card"><span class="stat-num"><?= number_format($stats['states']) ?></span><span class="stat-label">States</span></div>
  <div class="stat-card"><span class="stat-num"><?= number_format($stats['districts']) ?></span><span class="stat-label">Districts</span></div>
</div>

<div class="admin-actions">
  <a class="btn btn-primary" href="<?= base_url() ?>/admin/?add=1">+ Add New Post Office</a>
  <a class="btn btn-secondary" href="<?= base_url() ?>/admin/?pass=1">Change Password</a>
</div>

<h2>Search / Edit Post Offices</h2>
<form class="search-form" method="get" action="<?= base_url() ?>/admin/">
  <input type="text" name="q" value="<?= h($q) ?>" placeholder="Office name, PIN code or district...">
  <button type="submit" class="btn btn-primary">Search</button>
</form>

<?php if ($q !== ''): ?>
<p class="lead"><?= number_format($total) ?> result(s)</p>
<table class="data-table">
  <thead>
    <tr><th>Post Office</th><th>PIN Code</th><th>Type</th><th>District</th><th>State</th><th>Actions</th></tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= h($r['office_name']) ?></td>
      <td><?= h($r['pincode']) ?></td>
      <td><?= h($r['office_type']) ?></td>
      <td><?= h($r['district_name']) ?></td>
      <td><?= h($r['state_name']) ?></td>
      <td class="actions-cell">
        <a class="btn-sm" href="<?= base_url() ?>/admin/?edit=<?= (int)$r['id'] ?>">Edit</a>
        <form method="post" class="inline-form" onsubmit="return confirm('Delete this post office?');">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <input type="hidden" name="csrf" value="<?= h(admin_csrf_token()) ?>">
          <button type="submit" class="btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php if ($totalPages > 1): ?>
<nav class="pagination">
  <?php if ($page > 1): ?><a href="<?= base_url() ?>/admin/?q=<?= urlencode($q) ?>&page=<?= $page - 1 ?>">&laquo; Prev</a><?php endif; ?>
  <span>Page <?= $page ?> of <?= $totalPages ?></span>
  <?php if ($page < $totalPages): ?><a href="<?= base_url() ?>/admin/?q=<?= urlencode($q) ?>&page=<?= $page + 1 ?>">Next &raquo;</a><?php endif; ?>
</nav>
<?php endif; ?>
<?php endif; ?>

<?php if (isset($_GET['add']) || $editOffice): ?>
<h2><?= $editOffice ? 'Edit Post Office' : 'Add New Post Office' ?></h2>
<form method="post" class="edit-form">
  <input type="hidden" name="action" value="save">
  <input type="hidden" name="id" value="<?= $editOffice ? (int)$editOffice['id'] : 0 ?>">
  <input type="hidden" name="csrf" value="<?= h(admin_csrf_token()) ?>">

  <label>Post Office Name *</label>
  <input type="text" name="office_name" required value="<?= h($editOffice['office_name'] ?? '') ?>">

  <label>PIN Code * (6 digits)</label>
  <input type="text" name="pincode" required maxlength="6" pattern="\d{6}" value="<?= h($editOffice['pincode'] ?? '') ?>">

  <div class="form-row">
    <div>
      <label>Office Type</label>
      <select name="office_type">
        <?php foreach (['BO', 'SO', 'HO'] as $t): ?>
        <option value="<?= $t ?>" <?= ($editOffice['office_type'] ?? 'BO') === $t ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label>Delivery Status</label>
      <select name="delivery">
        <?php foreach (['Delivery', 'Non Delivery'] as $t): ?>
        <option value="<?= $t ?>" <?= ($editOffice['delivery'] ?? 'Delivery') === $t ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <label>Division</label>
  <input type="text" name="division" value="<?= h($editOffice['division'] ?? '') ?>">

  <label>Region</label>
  <input type="text" name="region" value="<?= h($editOffice['region'] ?? '') ?>">

  <label>Circle</label>
  <input type="text" name="circle" value="<?= h($editOffice['circle'] ?? '') ?>">

  <label>State *</label>
  <select id="admin-state">
    <option value="">-- Select State --</option>
    <?php foreach ($states as $s): ?>
    <option value="<?= (int)$s['id'] ?>" <?= $editOffice && (int)$editOffice['state_id'] === (int)$s['id'] ? 'selected' : '' ?>><?= h($s['name']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>District *</label>
  <select name="district_id" id="admin-district" <?= $editOffice ? '' : 'disabled' ?>>
    <option value="">-- Select District --</option>
    <?php if ($editOffice): ?><option value="<?= (int)$editOffice['district_id'] ?>" selected><?= h($editOffice['district_name'] ?? '') ?></option><?php endif; ?>
  </select>

  <button type="submit" class="btn btn-primary"><?= $editOffice ? 'Save Changes' : 'Add Post Office' ?></button>
  <a class="btn btn-ghost" href="<?= base_url() ?>/admin/">Cancel</a>
</form>
<?php endif; ?>

<?php if (isset($_GET['pass'])): ?>
<h2>Change Password</h2>
<form method="post" class="edit-form">
  <input type="hidden" name="action" value="password">
  <input type="hidden" name="csrf" value="<?= h(admin_csrf_token()) ?>">
  <label>Current Password</label>
  <input type="password" name="old_password" required>
  <label>New Password (min 6 characters)</label>
  <input type="password" name="new_password" required minlength="6">
  <button type="submit" class="btn btn-primary">Change Password</button>
</form>
<?php endif; ?>

<?php admin_footer(); ?>
