<?php
// Common header for all public pages.
// $pageTitle and $pageDesc must be set before including this file.
$pageTitle = $pageTitle ?? SITE_NAME;
$pageDesc = $pageDesc ?? 'Find PIN code of any post office, village or city in India. Search by state, district or post office name.';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($pageTitle) ?></title>
<meta name="description" content="<?= h($pageDesc) ?>">
<link rel="stylesheet" href="<?= base_url() ?>/assets/style.css">
<script>window.BASE_URL = "<?= h(base_url()) ?>";</script>
</head>
<body class="<?= h($bodyClass) ?>">

<header class="topbar">
  <div class="wrap topbar-inner">
    <a class="brand" href="<?= base_url() ?>/">
      <span class="brand-mark">PIN</span> <span class="brand-text">India Pincode Directory</span>
    </a>
    <nav class="nav">
      <a href="<?= base_url() ?>/">Home</a>
      <a href="<?= base_url() ?>/search.php">Search Office</a>
      <a href="<?= base_url() ?>/states.php">All States</a>
    </nav>
  </div>
</header>

<div class="wrap">
