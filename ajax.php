<?php
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';
$out = [];

switch ($action) {
    case 'districts':
        $stateId = (int)($_GET['state_id'] ?? 0);
        $stmt = db()->prepare("SELECT id, name FROM districts WHERE state_id = ? ORDER BY name");
        $stmt->execute([$stateId]);
        $out = $stmt->fetchAll();
        break;

    case 'offices':
        $districtId = (int)($_GET['district_id'] ?? 0);
        $stmt = db()->prepare("SELECT id, office_name, pincode FROM post_offices WHERE district_id = ? ORDER BY office_name");
        $stmt->execute([$districtId]);
        $out = $stmt->fetchAll();
        break;

    default:
        http_response_code(400);
        $out = ['error' => 'Unknown action'];
}

echo json_encode($out, JSON_UNESCAPED_UNICODE);
