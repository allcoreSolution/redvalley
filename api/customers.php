<?php
/**
 * RedValley Fashion - Customers Directory & Balance API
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

// GET: List customers
if ($method === 'GET') {
    $search = trim($_GET['search'] ?? '');
    $query = "SELECT * FROM customers WHERE 1=1";
    $params = [];

    if (!empty($search)) {
        $query .= " AND (name LIKE :s OR phone LIKE :s OR city LIKE :s OR email LIKE :s)";
        $params[':s'] = '%' . $search . '%';
    }

    $query .= " ORDER BY total_spent DESC, id DESC";
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $customers = $stmt->fetchAll();

    $totalReceivable = 0;
    $totalRevenue = 0;
    foreach ($customers as $c) {
        $totalReceivable += floatval($c['balance_due']);
        $totalRevenue += floatval($c['total_spent']);
    }

    jsonResponse(true, [
        'customers' => $customers,
        'total_count' => count($customers),
        'total_receivable' => $totalReceivable,
        'total_spent' => $totalRevenue
    ]);
}

// POST: Add new customer
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $name = trim($data['name'] ?? '');
    $phone = trim($data['phone'] ?? '');
    $email = trim($data['email'] ?? '');
    $city = trim($data['city'] ?? '');
    $address = trim($data['address'] ?? '');
    $balance_due = floatval($data['balance_due'] ?? 0.00);
    $notes = trim($data['notes'] ?? '');

    if (empty($name) || empty($phone)) {
        jsonResponse(false, [], 'Customer Name and Phone number are required.', 400);
    }

    try {
        $stmt = $db->prepare("INSERT INTO customers (name, phone, email, city, address, balance_due, notes)
            VALUES (:name, :phone, :email, :city, :address, :balance_due, :notes)");

        $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email,
            ':city' => $city,
            ':address' => $address,
            ':balance_due' => $balance_due,
            ':notes' => $notes
        ]);

        $id = $db->lastInsertId();

        if ($balance_due > 0) {
            try {
                $db->prepare("INSERT INTO ledger_entries (party_type, party_id, party_name, party_phone, entry_type, debit, balance, description, entry_date)
                    VALUES ('customer', :pid, :pname, :pphone, 'Adjustment', :deb, :bal, 'Opening Balance Receivable', CURDATE())")
                   ->execute([':pid' => $id, ':pname' => $name, ':pphone' => $phone, ':deb' => $balance_due, ':bal' => $balance_due]);
            } catch (Exception $e) {}
        }

        jsonResponse(true, ['customer_id' => $id], 'Customer added successfully.');

    } catch (PDOException $e) {
        jsonResponse(false, [], 'Customer with this phone already exists.', 409);
    }
}

// PUT: Update customer
elseif ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id'] ?? 0);

    if ($id <= 0) {
        jsonResponse(false, [], 'Valid Customer ID required.', 400);
    }

    $stmt = $db->prepare("UPDATE customers SET 
        name = :name, 
        phone = :phone, 
        email = :email, 
        city = :city, 
        address = :address, 
        balance_due = :balance_due, 
        notes = :notes 
        WHERE id = :id");

    $stmt->execute([
        ':name' => trim($data['name'] ?? ''),
        ':phone' => trim($data['phone'] ?? ''),
        ':email' => trim($data['email'] ?? ''),
        ':city' => trim($data['city'] ?? ''),
        ':address' => trim($data['address'] ?? ''),
        ':balance_due' => floatval($data['balance_due'] ?? 0.00),
        ':notes' => trim($data['notes'] ?? ''),
        ':id' => $id
    ]);

    jsonResponse(true, [], 'Customer details updated successfully.');
}
