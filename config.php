<?php
// Database settings.
// LOCAL (this PC): uses the portable MariaDB in the server folder.
// HOSTING: change DB_HOST to "localhost", DB_PORT to 3306,
//          and DB_USER / DB_PASS / DB_NAME to your cPanel MySQL details.

define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3307);
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pincode_db');

define('SITE_NAME', 'India Pincode Directory');
define('SITE_URL', ''); // e.g. 'https://yoursite.com' (no trailing slash) for SEO links

session_start();

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function slugify(string $s): string
{
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    $s = trim($s, '-');
    return $s !== '' ? $s : 'x';
}

function base_url(): string
{
    return SITE_URL;
}

function url_state(string $slug): string
{
    return base_url() . '/state/' . urlencode($slug);
}

function url_district(string $slug): string
{
    return base_url() . '/district/' . urlencode($slug);
}

function url_pincode(string $pincode): string
{
    return base_url() . '/pincode/' . urlencode($pincode);
}

function url_office(int $id, string $name): string
{
    return base_url() . '/office/' . $id . '/' . urlencode(slugify($name));
}
