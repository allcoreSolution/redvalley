<?php
/**
 * Ruchi Unique Fashion - Orders API with Live GPS Coordinates
 * Supports:
 * - POST: Customer places order from storefront (captures items + GPS lat/lng & Google Maps pin)
 * - GET: Admin fetches orders list or details
 * - PUT: Admin updates order status & courier tracking details
 */

session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../database/db.php';

function jsonResponse($success, $data = [], $message = '', $code = 200) {
    http_response_code($code);
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}

$db = getDB();
$method = $_SERVER['REQUEST_METHOD'];

// 1. POST: Place New Order (Public Storefront)
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $customer_name = trim($input['name'] ?? '');
    $customer_phone = trim($input['phone'] ?? '');
    $customer_email = trim($input['email'] ?? '');
    $delivery_address = trim($input['address'] ?? '');
    $pincode = trim($input['pincode'] ?? '');
    $city = trim($input['city'] ?? '');
    $state = trim($input['state'] ?? '');
    $payment_method = trim($input['payment_method'] ?? 'COD');
    $coupon_code = trim($input['coupon_code'] ?? '');
    $items = $input['items'] ?? [];

    // GPS Live Delivery Coordinates
    $latitude = isset($input['latitude']) && is_numeric($input['latitude']) ? floatval($input['latitude']) : null;
    $longitude = isset($input['longitude']) && is_numeric($input['longitude']) ? floatval($input['longitude']) : null;
    $maps_url = ($latitude && $longitude) ? "https://www.google.com/maps?q={$latitude},{$longitude}" : null;

    if (empty($customer_name) || empty($customer_phone) || empty($delivery_address) || empty($pincode) || empty($items)) {
        jsonResponse(false, [], 'Name, phone, address, pincode, and cart items are required.', 400);
    }

    // Calculate subtotal from items
    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += floatval($item['price']) * intval($item['quantity']);
    }

    // Calculate discount
    $discount_amount = 0;
    if ($coupon_code === 'REDVALLEY20' || $coupon_code === 'RUCHI20') {
        $discount_amount = round($subtotal * 0.20, 2);
    } elseif ($coupon_code === 'WELCOME150') {
        $discount_amount = min(150, $subtotal);
    }

    $total_amount = max(0, $subtotal - $discount_amount);
    $order_number = 'RV-' . date('Y') . '-' . mt_rand(1000, 9999);

    try {
        $db->beginTransaction();

        $stmt = $db->prepare("INSERT INTO orders 
            (order_number, customer_name, customer_email, customer_phone, delivery_address, pincode, city, state, latitude, longitude, maps_url, subtotal, discount_amount, coupon_code, total_amount, payment_method, order_status, courier_partner)
            VALUES 
            (:order_number, :customer_name, :customer_email, :customer_phone, :delivery_address, :pincode, :city, :state, :latitude, :longitude, :maps_url, :subtotal, :discount_amount, :coupon_code, :total_amount, :payment_method, 'Pending', 'BlueDart Express')");

        $stmt->execute([
            ':order_number' => $order_number,
            ':customer_name' => $customer_name,
            ':customer_email' => $customer_email,
            ':customer_phone' => $customer_phone,
            ':delivery_address' => $delivery_address,
            ':pincode' => $pincode,
            ':city' => !empty($city) ? $city : 'Customer City',
            ':state' => !empty($state) ? $state : 'India',
            ':latitude' => $latitude,
            ':longitude' => $longitude,
            ':maps_url' => $maps_url,
            ':subtotal' => $subtotal,
            ':discount_amount' => $discount_amount,
            ':coupon_code' => !empty($coupon_code) ? $coupon_code : null,
            ':total_amount' => $total_amount,
            ':payment_method' => $payment_method
        ]);

        $order_id = $db->lastInsertId();

        // Insert items
        $itemStmt = $db->prepare("INSERT INTO order_items 
            (order_id, product_id, product_name, product_image, size, price, quantity)
            VALUES 
            (:order_id, :product_id, :product_name, :product_image, :size, :price, :quantity)");

        foreach ($items as $item) {
            $itemStmt->execute([
                ':order_id' => $order_id,
                ':product_id' => intval($item['id'] ?? 1),
                ':product_name' => $item['title'] ?? 'Fashion Product',
                ':product_image' => $item['primaryImage'] ?? '',
                ':size' => $item['size'] ?? 'M',
                ':price' => floatval($item['price']),
                ':quantity' => intval($item['quantity'] ?? 1)
            ]);
        }

        $db->commit();

        jsonResponse(true, [
            'order_id' => $order_id,
            'order_number' => $order_number,
            'total_amount' => $total_amount,
            'maps_url' => $maps_url
        ], 'Order placed successfully.');

    } catch (Exception $e) {
        $db->rollBack();
        jsonResponse(false, [], 'Failed to place order: ' . $e->getMessage(), 500);
    }
}

// 2. GET: List Orders / View Single Order
elseif ($method === 'GET') {
    $order_id = isset($_GET['id']) ? intval($_GET['id']) : null;
    $order_number = $_GET['order_number'] ?? null;
    $status = $_GET['status'] ?? null;
    $has_gps = isset($_GET['has_gps']) ? true : false;

    // Single Order Details
    if ($order_id || $order_number) {
        $sql = "SELECT * FROM orders WHERE " . ($order_id ? "id = :val" : "order_number = :val");
        $stmt = $db->prepare($sql);
        $stmt->execute([':val' => $order_id ? $order_id : $order_number]);
        $order = $stmt->fetch();

        if ($order) {
            // Get order items
            $itemStmt = $db->prepare("SELECT * FROM order_items WHERE order_id = :oid");
            $itemStmt->execute([':oid' => $order['id']]);
            $order['items'] = $itemStmt->fetchAll();
            jsonResponse(true, ['order' => $order]);
        } else {
            jsonResponse(false, [], 'Order not found.', 404);
        }
    }

    // List Orders (with optional status or GPS filter)
    $query = "SELECT o.*, COUNT(oi.id) as total_items FROM orders o 
              LEFT JOIN order_items oi ON o.id = oi.order_id";
    $params = [];
    $where = [];

    if ($status && $status !== 'all') {
        $where[] = "o.order_status = :status";
        $params[':status'] = $status;
    }

    if ($has_gps) {
        $where[] = "o.latitude IS NOT NULL AND o.longitude IS NOT NULL";
    }

    if (!empty($where)) {
        $query .= " WHERE " . implode(' AND ', $where);
    }

    $query .= " GROUP BY o.id ORDER BY o.id DESC";

    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $orders = $stmt->fetchAll();

    jsonResponse(true, ['orders' => $orders, 'count' => count($orders)]);
}

// 3. PUT: Update Order Status & Courier Dispatch Details (Admin Only)
elseif ($method === 'PUT') {
    if (empty($_SESSION['admin_logged_in'])) {
        jsonResponse(false, [], 'Unauthorized. Admin login required.', 401);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $order_id = intval($input['id'] ?? 0);
    $order_status = trim($input['order_status'] ?? '');
    $tracking_number = trim($input['tracking_number'] ?? '');
    $courier_partner = trim($input['courier_partner'] ?? '');

    if ($order_id <= 0) {
        jsonResponse(false, [], 'Valid order ID is required.', 400);
    }

    $updates = [];
    $params = [':id' => $order_id];

    if (!empty($order_status)) {
        $updates[] = "order_status = :status";
        $params[':status'] = $order_status;
    }
    if (isset($input['tracking_number'])) {
        $updates[] = "tracking_number = :track";
        $params[':track'] = $tracking_number;
    }
    if (isset($input['courier_partner'])) {
        $updates[] = "courier_partner = :courier";
        $params[':courier'] = $courier_partner;
    }

    if (empty($updates)) {
        jsonResponse(false, [], 'No update fields provided.', 400);
    }

    $sql = "UPDATE orders SET " . implode(', ', $updates) . " WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    jsonResponse(true, [], 'Order updated successfully.');
}
