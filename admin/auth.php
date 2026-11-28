<?php
require dirname(__DIR__) . '/config.php';

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function admin_require_login(): void
{
    if (!admin_logged_in()) {
        header('Location: ' . base_url() . '/admin/login.php');
        exit;
    }
}

function admin_csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function admin_csrf_check(): void
{
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) {
        http_response_code(403);
        exit('Invalid request. Go back and try again.');
    }
}

function admin_header(string $title): void
{
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta name="robots" content="noindex, nofollow">';
    echo '<title>' . h($title) . ' - Admin</title>';
    echo '<link rel="stylesheet" href="' . base_url() . '/assets/style.css">';
    echo '<link rel="stylesheet" href="' . base_url() . '/admin/admin.css">';
    echo '</head><body class="admin-body">';
    echo '<header class="topbar"><div class="wrap topbar-inner">';
    echo '<span class="brand"><span class="brand-mark">PIN</span> <span class="brand-text">Admin Panel</span></span>';
    echo '<nav class="nav">';
    if (admin_logged_in()) {
        echo '<a href="' . base_url() . '/admin/">Dashboard</a>';
        echo '<a href="' . base_url() . '/" target="_blank">View Site</a>';
        echo '<a href="' . base_url() . '/admin/logout.php">Logout</a>';
    }
    echo '</nav></div></header><div class="wrap">';
}

function admin_footer(): void
{
    echo '</div><script src="' . base_url() . '/assets/site.js"></script>';
    echo '<script src="' . base_url() . '/admin/admin.js"></script></body></html>';
}
