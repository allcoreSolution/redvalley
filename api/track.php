<?php
/**
 * RedValley Fashion - Customer Live Order Tracking API
 * Allows customer to track order status, courier info, and delivery location pin
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../database/db.php';

function jsonResponse($success, $data = [], $message = '', $code = 200) {
    http_response_code($code);
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}

$db = getDB();
$order_number = trim($_GET['order_number'] ?? $_GET['track'] ?? '');

if (empty($order_number)) {
    jsonResponse(false, [], 'Order Number is required to track shipment.', 400);
}

$stmt = $db->prepare("SELECT id, order_number, customer_name, city, state, pincode, order_status, tracking_number, courier_partner, maps_url, created_at, updated_at, total_amount FROM orders WHERE order_number = :onum LIMIT 1");
$stmt->execute([':onum' => $order_number]);
$order = $stmt->fetch();

if (!$order) {
    jsonResponse(false, [], 'No order found with number: ' . htmlspecialchars($order_number), 404);
}

// Fetch items summary
$itemStmt = $db->prepare("SELECT product_name, size, quantity, price, product_image FROM order_items WHERE order_id = :oid");
$itemStmt->execute([':oid' => $order['id']]);
$order['items'] = $itemStmt->fetchAll();

// Determine stepper active step (0: Pending, 1: Confirmed, 2: Dispatched, 3: Out for Delivery, 4: Delivered)
$stepMap = [
    'Pending' => 0,
    'Confirmed' => 1,
    'Dispatched' => 2,
    'Out for Delivery' => 3,
    'Delivered' => 4,
    'Cancelled' => -1
];

$order['current_step'] = $stepMap[$order['order_status']] ?? 0;

jsonResponse(true, ['order' => $order], 'Order tracking details retrieved.');
