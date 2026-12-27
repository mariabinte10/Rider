<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/controllers/DeliveryController.php';

$controller = new DeliveryController($conn);
$action = $_GET['action'] ?? '';
$page = $_GET['page'] ?? 'queue';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'queueSummary') {
    $controller->queueSummaryJson();
} elseif ($page === 'details') {
    $controller->details($id);
} elseif ($page === 'confirm') {
    $controller->confirm($id);
} else {
    $controller->index();
}
?>
