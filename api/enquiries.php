<?php
/**
 * RedValley Fashion - Order Enquiries & Direct Sales API
 * Supports:
 * - POST: Public Storefront "Order Now / Enquiry" submission
 * - GET: Admin list/filter enquiries
 * - PUT: Admin update status (Contacted, Confirmed, Dispatched, etc.)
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

// 1. POST: Submit New Order Enquiry (Storefront Public)
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $name = trim($input['name'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $city = trim($input['city'] ?? '');
    $address = trim($input['address'] ?? '');
    $product_id = isset($input['product_id']) ? intval($input['product_id']) : null;
    $product_name = trim($input['product_name'] ?? 'RedValley Style');
    $product_image = trim($input['product_image'] ?? '');
    $size = trim($input['size'] ?? 'M');
    $quantity = isset($input['quantity']) && intval($input['quantity']) > 0 ? intval($input['quantity']) : 1;
    $unit_price = isset($input['price']) ? floatval($input['price']) : 0.00;
    $total_amount = $unit_price * $quantity;
    $contact_pref = trim($input['contact_preference'] ?? 'Call or WhatsApp');
    $notes = trim($input['notes'] ?? '');
    $source = trim($input['source'] ?? 'Website Enquiry');

    if (empty($name) || empty($phone)) {
        jsonResponse(false, [], 'Customer Name and Mobile Number are required.', 400);
    }

    $enquiry_number = 'ENQ-' . date('Y') . '-' . mt_rand(1000, 9999);

    try {
        $stmt = $db->prepare("INSERT INTO enquiries 
            (enquiry_number, customer_name, customer_phone, city, delivery_address, product_id, product_name, product_image, selected_size, quantity, unit_price, total_amount, contact_preference, source, status, admin_notes)
            VALUES
            (:enquiry_number, :customer_name, :customer_phone, :city, :delivery_address, :product_id, :product_name, :product_image, :selected_size, :quantity, :unit_price, :total_amount, :contact_preference, :source, 'New Enquiry', :admin_notes)");

        $stmt->execute([
            ':enquiry_number' => $enquiry_number,
            ':customer_name' => $name,
            ':customer_phone' => $phone,
            ':city' => $city,
            ':delivery_address' => $address,
            ':product_id' => $product_id,
            ':product_name' => $product_name,
            ':product_image' => $product_image,
            ':selected_size' => $size,
            ':quantity' => $quantity,
            ':unit_price' => $unit_price,
            ':total_amount' => $total_amount,
            ':contact_preference' => $contact_pref,
            ':source' => $source,
            ':admin_notes' => $notes
        ]);

        $enquiryId = $db->lastInsertId();

        // Automatically record or update customer directory
        try {
            $custCheck = $db->prepare("SELECT id, total_orders, total_spent FROM customers WHERE phone = :phone LIMIT 1");
            $custCheck->execute([':phone' => $phone]);
            $existingCust = $custCheck->fetch();

            if ($existingCust) {
                $db->prepare("UPDATE customers SET total_orders = total_orders + 1, total_spent = total_spent + :amt, city = COALESCE(NULLIF(:city, ''), city), address = COALESCE(NULLIF(:addr, ''), address) WHERE id = :id")
                   ->execute([':amt' => $total_amount, ':city' => $city, ':addr' => $address, ':id' => $existingCust['id']]);
            } else {
                $db->prepare("INSERT INTO customers (name, phone, city, address, total_orders, total_spent) VALUES (:name, :phone, :city, :address, 1, :total_spent)")
                   ->execute([':name' => $name, ':phone' => $phone, ':city' => $city, ':address' => $address, ':total_spent' => $total_amount]);
            }
        } catch (Exception $e) {}

        jsonResponse(true, [
            'enquiry_id' => $enquiryId,
            'enquiry_number' => $enquiry_number,
            'customer_name' => $name,
            'phone' => $phone,
            'total_amount' => $total_amount
        ], 'Order enquiry received successfully! RedValley team will contact you shortly.');

    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to submit enquiry: ' . $e->getMessage(), 500);
    }
}

// 2. GET: List Enquiries (Admin)
elseif ($method === 'GET') {
    $status = $_GET['status'] ?? 'all';
    $search = trim($_GET['search'] ?? '');
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;

    $query = "SELECT * FROM enquiries WHERE 1=1";
    $params = [];

    if ($status !== 'all' && !empty($status)) {
        $query .= " AND status = :status";
        $params[':status'] = $status;
    }

    if (!empty($search)) {
        $query .= " AND (enquiry_number LIKE :search OR customer_name LIKE :search OR customer_phone LIKE :search OR product_name LIKE :search OR city LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }

    $query .= " ORDER BY id DESC LIMIT " . $limit;

    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $enquiries = $stmt->fetchAll();

    jsonResponse(true, ['enquiries' => $enquiries, 'count' => count($enquiries)]);
}

// 3. PUT: Update Enquiry Status / Notes (Admin)
elseif ($method === 'PUT') {
    if (empty($_SESSION['admin_logged_in'])) {
        jsonResponse(false, [], 'Unauthorized. Admin login required.', 401);
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id'] ?? 0);

    if ($id <= 0) {
        jsonResponse(false, [], 'Valid Enquiry ID is required.', 400);
    }

    $status = trim($data['status'] ?? '');
    $admin_notes = trim($data['admin_notes'] ?? '');
    $payment_status = trim($data['payment_status'] ?? '');

    $fields = [];
    $params = [':id' => $id];

    if (!empty($status)) {
        $fields[] = "status = :status";
        $params[':status'] = $status;
    }
    if (isset($data['admin_notes'])) {
        $fields[] = "admin_notes = :admin_notes";
        $params[':admin_notes'] = $admin_notes;
    }
    if (!empty($payment_status)) {
        $fields[] = "payment_status = :payment_status";
        $params[':payment_status'] = $payment_status;
    }

    if (empty($fields)) {
        jsonResponse(false, [], 'No fields to update.', 400);
    }

    $query = "UPDATE enquiries SET " . implode(', ', $fields) . " WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->execute($params);

    jsonResponse(true, [], 'Enquiry updated successfully.');
}
