<?php
/**
 * RedValley Fashion - Vendors / Suppliers Management API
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

try {
    // GET: List all vendors
    if ($method === 'GET') {
        $search = trim($_GET['search'] ?? '');
        $query = "SELECT * FROM vendors WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $query .= " AND (name LIKE :s OR company_name LIKE :s OR phone LIKE :s OR city LIKE :s)";
            $params[':s'] = '%' . $search . '%';
        }

        $query .= " ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        $vendors = $stmt->fetchAll();

        // Summary totals
        $totalBalance = 0;
        $totalPurchases = 0;
        foreach ($vendors as $v) {
            $totalBalance += floatval($v['balance_due'] ?? 0);
            $totalPurchases += floatval($v['total_purchases'] ?? 0);
        }

        jsonResponse(true, [
            'vendors' => $vendors,
            'total_count' => count($vendors),
            'total_balance_due' => $totalBalance,
            'total_purchases' => $totalPurchases
        ]);
    }

    // POST: Add new vendor
    elseif ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $name = trim($data['name'] ?? '');
        $company_name = trim($data['company_name'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $email = trim($data['email'] ?? '');
        $city = trim($data['city'] ?? '');
        $address = trim($data['address'] ?? '');
        $gstin = trim($data['gstin'] ?? '');
        $opening_balance = floatval($data['balance_due'] ?? 0.00);
        $notes = trim($data['notes'] ?? '');

        if (empty($name) || empty($phone)) {
            jsonResponse(false, [], 'Vendor Name and Phone are required.', 400);
        }

        $stmt = $db->prepare("INSERT INTO vendors (name, company_name, phone, email, city, address, gstin, balance_due, notes) 
            VALUES (:name, :company, :phone, :email, :city, :address, :gstin, :balance_due, :notes)");

        $stmt->execute([
            ':name' => $name,
            ':company' => $company_name,
            ':phone' => $phone,
            ':email' => $email,
            ':city' => $city,
            ':address' => $address,
            ':gstin' => $gstin,
            ':balance_due' => $opening_balance,
            ':notes' => $notes
        ]);

        $id = $db->lastInsertId();

        // If opening balance > 0, log opening entry in ledger
        if ($opening_balance > 0) {
            try {
                $db->prepare("INSERT INTO ledger_entries (party_type, party_id, party_name, party_phone, entry_type, credit, balance, description, entry_date)
                    VALUES ('vendor', :pid, :pname, :pphone, 'Adjustment', :credit, :bal, 'Opening Balance Payable', CURDATE())")
                   ->execute([':pid' => $id, ':pname' => $name, ':pphone' => $phone, ':credit' => $opening_balance, ':bal' => $opening_balance]);
            } catch (Exception $e) {}
        }

        jsonResponse(true, ['vendor_id' => $id], 'Vendor added successfully.');
    }

    // PUT: Update vendor
    elseif ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = intval($data['id'] ?? 0);

        if ($id <= 0) {
            jsonResponse(false, [], 'Valid Vendor ID required.', 400);
        }

        $stmt = $db->prepare("UPDATE vendors SET 
            name = :name, 
            company_name = :company, 
            phone = :phone, 
            email = :email, 
            city = :city, 
            address = :address, 
            gstin = :gstin, 
            balance_due = :balance_due, 
            notes = :notes 
            WHERE id = :id");

        $stmt->execute([
            ':name' => trim($data['name'] ?? ''),
            ':company' => trim($data['company_name'] ?? ''),
            ':phone' => trim($data['phone'] ?? ''),
            ':email' => trim($data['email'] ?? ''),
            ':city' => trim($data['city'] ?? ''),
            ':address' => trim($data['address'] ?? ''),
            ':gstin' => trim($data['gstin'] ?? ''),
            ':balance_due' => floatval($data['balance_due'] ?? 0.00),
            ':notes' => trim($data['notes'] ?? ''),
            ':id' => $id
        ]);

        jsonResponse(true, [], 'Vendor details updated successfully.');
    }

    // DELETE: Delete vendor
    elseif ($method === 'DELETE') {
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            jsonResponse(false, [], 'Valid Vendor ID required.', 400);
        }

        $db->prepare("DELETE FROM vendors WHERE id = :id")->execute([':id' => $id]);
        jsonResponse(true, [], 'Vendor removed.');
    }
} catch (PDOException $e) {
    if ($e->getCode() == 23000 || strpos($e->getMessage(), 'Duplicate entry') !== false) {
        jsonResponse(false, [], 'A vendor with this phone number or details already exists.', 409);
    }
    jsonResponse(false, ['db_error' => $e->getMessage()], 'Database Error: ' . $e->getMessage(), 500);
} catch (Throwable $e) {
    jsonResponse(false, ['error' => $e->getMessage()], 'Server Error: ' . $e->getMessage(), 500);
}
