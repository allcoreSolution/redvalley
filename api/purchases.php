<?php
/**
 * RedValley Fashion - Purchases & Inward Stock Management API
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

// GET: List purchases
if ($method === 'GET') {
    $vendor_id = isset($_GET['vendor_id']) ? intval($_GET['vendor_id']) : 0;
    $search = trim($_GET['search'] ?? '');

    $query = "SELECT * FROM purchases WHERE 1=1";
    $params = [];

    if ($vendor_id > 0) {
        $query .= " AND vendor_id = :vid";
        $params[':vid'] = $vendor_id;
    }

    if (!empty($search)) {
        $query .= " AND (invoice_no LIKE :s OR vendor_name LIKE :s OR items_summary LIKE :s)";
        $params[':s'] = '%' . $search . '%';
    }

    $query .= " ORDER BY purchase_date DESC, id DESC";
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $purchases = $stmt->fetchAll();

    $totalAmount = 0;
    $totalPaid = 0;
    $totalDue = 0;
    foreach ($purchases as $p) {
        $totalAmount += floatval($p['total_amount']);
        $totalPaid += floatval($p['paid_amount']);
        $totalDue += floatval($p['balance_due']);
    }

    jsonResponse(true, [
        'purchases' => $purchases,
        'count' => count($purchases),
        'total_amount' => $totalAmount,
        'total_paid' => $totalPaid,
        'total_due' => $totalDue
    ]);
}

// POST: Add new purchase bill
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $vendor_id = intval($data['vendor_id'] ?? 0);
    $invoice_no = trim($data['invoice_no'] ?? '');
    $total_amount = floatval($data['total_amount'] ?? 0);
    $paid_amount = floatval($data['paid_amount'] ?? 0);
    $purchase_date = trim($data['purchase_date'] ?? date('Y-m-d'));
    $items_summary = trim($data['items_summary'] ?? '');
    $notes = trim($data['notes'] ?? '');
    $product_id = isset($data['product_id']) ? intval($data['product_id']) : 0;
    $added_stock = isset($data['quantity']) ? intval($data['quantity']) : 0;

    if ($vendor_id <= 0 || $total_amount <= 0) {
        jsonResponse(false, [], 'Valid Vendor and Total Amount are required.', 400);
    }

    // Get vendor details
    $vStmt = $db->prepare("SELECT name, phone, balance_due, total_purchases FROM vendors WHERE id = :id LIMIT 1");
    $vStmt->execute([':id' => $vendor_id]);
    $vendor = $vStmt->fetch();

    if (!$vendor) {
        jsonResponse(false, [], 'Selected Vendor not found.', 404);
    }

    if (empty($invoice_no)) {
        $invoice_no = 'PUR-' . date('Y') . '-' . mt_rand(1000, 9999);
    }

    $balance_due = max(0, $total_amount - $paid_amount);
    $status = ($balance_due <= 0) ? 'Paid' : (($paid_amount > 0) ? 'Partial' : 'Due');

    try {
        $db->beginTransaction();

        $stmt = $db->prepare("INSERT INTO purchases 
            (invoice_no, vendor_id, vendor_name, total_amount, paid_amount, balance_due, payment_status, purchase_date, items_summary, notes)
            VALUES
            (:inv, :vid, :vname, :tot, :paid, :bal, :stat, :pdate, :items, :notes)");

        $stmt->execute([
            ':inv' => $invoice_no,
            ':vid' => $vendor_id,
            ':vname' => $vendor['name'],
            ':tot' => $total_amount,
            ':paid' => $paid_amount,
            ':bal' => $balance_due,
            ':stat' => $status,
            ':pdate' => $purchase_date,
            ':items' => $items_summary,
            ':notes' => $notes
        ]);

        $purchaseId = $db->lastInsertId();

        // Update vendor totals & balance
        $db->prepare("UPDATE vendors SET total_purchases = total_purchases + :tot, balance_due = balance_due + :bal WHERE id = :vid")
           ->execute([':tot' => $total_amount, ':bal' => $balance_due, ':vid' => $vendor_id]);

        // Auto update product stock if product is linked
        if ($product_id > 0 && $added_stock > 0) {
            $db->prepare("UPDATE products SET stock_count = stock_count + :qty WHERE id = :pid")
               ->execute([':qty' => $added_stock, ':pid' => $product_id]);
        }

        // Ledger Entry 1: Bill creation (Credit to vendor)
        $newVendorBal = floatval($vendor['balance_due']) + $balance_due;
        $db->prepare("INSERT INTO ledger_entries (party_type, party_id, party_name, party_phone, entry_type, credit, balance, reference_no, description, entry_date)
            VALUES ('vendor', :vid, :vname, :vphone, 'Purchase', :tot, :bal, :inv, :desc, :pdate)")
           ->execute([
               ':vid' => $vendor_id,
               ':vname' => $vendor['name'],
               ':vphone' => $vendor['phone'],
               ':tot' => $total_amount,
               ':bal' => $newVendorBal,
               ':inv' => $invoice_no,
               ':desc' => "Purchase Bill #{$invoice_no} ({$items_summary})",
               ':pdate' => $purchase_date
           ]);

        // Ledger Entry 2: If paid part/full upfront, record payment debit
        if ($paid_amount > 0) {
            $db->prepare("INSERT INTO ledger_entries (party_type, party_id, party_name, party_phone, entry_type, debit, balance, reference_no, description, entry_date)
                VALUES ('vendor', :vid, :vname, :vphone, 'Payment Paid', :paid, :bal, :inv, :desc, :pdate)")
               ->execute([
                   ':vid' => $vendor_id,
                   ':vname' => $vendor['name'],
                   ':vphone' => $vendor['phone'],
                   ':paid' => $paid_amount,
                   ':bal' => $newVendorBal,
                   ':inv' => $invoice_no,
                   ':desc' => "Payment paid against Bill #{$invoice_no}",
                   ':pdate' => $purchase_date
               ]);
        }

        $db->commit();
        jsonResponse(true, ['purchase_id' => $purchaseId, 'invoice_no' => $invoice_no], 'Purchase bill recorded and vendor ledger updated.');

    } catch (Exception $e) {
        $db->rollBack();
        jsonResponse(false, [], 'Failed to record purchase: ' . $e->getMessage(), 500);
    }
}
