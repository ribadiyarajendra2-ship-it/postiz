<?php
// Router for PHP built-in server (local testing only).
// Start with: php -S 127.0.0.1:8000 router.php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rawurldecode($uri);

if ($uri !== '/' && is_file(__DIR__ . $uri)) {
    return false; // let the built-in server serve real files (css, js, images)
}

if (preg_match('#^/state/([a-z0-9\-]+)/?$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/state.php';
    return true;
}
if (preg_match('#^/district/([a-z0-9\-]+)/?$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/district.php';
    return true;
}
if (preg_match('#^/pincode/(\d{6})/?$#', $uri, $m)) {
    $_GET['code'] = $m[1];
    require __DIR__ . '/pincode.php';
    return true;
}
if (preg_match('#^/office/(\d+)(?:/[a-z0-9\-]+)?/?$#', $uri, $m)) {
    $_GET['id'] = $m[1];
    require __DIR__ . '/office.php';
    return true;
}
if (preg_match('#^/admin(?:/|$)#', $uri)) {
    $file = __DIR__ . $uri;
    if (is_file($file)) {
        return false;
    }
    require __DIR__ . '/admin/index.php';
    return true;
}
if ($uri === '/' || $uri === '/index.php') {
    require __DIR__ . '/index.php';
    return true;
}

http_response_code(404);
header('Content-Type: text/html; charset=utf-8');
echo '<h1>404 - Page Not Found</h1><p><a href="/">Go to Home</a></p>';
return true;
