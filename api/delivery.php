<?php
// api/delivery.php  –  Delivery fee lookup
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$district = sanitize($_GET['district'] ?? '');
if (!$district) {
    echo json_encode(['success' => false]);
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT fee, estimated_days FROM delivery_zones WHERE district = ?");
$stmt->execute([$district]);
$zone = $stmt->fetch();

if ($zone) {
    echo json_encode(['success' => true, 'fee' => (int)$zone['fee'], 'days' => $zone['estimated_days']]);
} else {
    echo json_encode(['success' => true, 'fee' => 120000, 'days' => 7]);
}
