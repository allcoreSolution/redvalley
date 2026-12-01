<?php
/**
 * RedValley Fashion - Khata Book & Ledger API
 * Tracks all Debits, Credits and Outstanding Balances for Customers and Vendors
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

// GET: Retrieve ledger transactions
if ($method === 'GET') {
    $party_type = $_GET['party_type'] ?? 'all';
    $party_id = isset($_GET['party_id']) ? intval($_GET['party_id']) : 0;
    $search = trim($_GET['search'] ?? '');
    $limit = isset($_GET['limit']) ? max(1, min(10000, intval($_GET['limit']))) : 2000;

    $query = "SELECT * FROM ledger_entries WHERE 1=1";
    $params = [];

    if ($party_type !== 'all' && ($party_type === 'customer' || $party_type === 'vendor')) {
        $query .= " AND party_type = :ptype";
        $params[':ptype'] = $party_type;
    }

    if ($party_id > 0) {
        $query .= " AND party_id = :pid";
        $params[':pid'] = $party_id;
    }

    if (!empty($search)) {
        $query .= " AND (party_name LIKE :s OR party_phone LIKE :s OR reference_no LIKE :s OR description LIKE :s)";
        $params[':s'] = '%' . $search . '%';
    }

    $query .= " ORDER BY entry_date DESC, id DESC LIMIT " . $limit;
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $entries = $stmt->fetchAll();

    $totalDebit = 0;
    $totalCredit = 0;
    foreach ($entries as $e) {
        $totalDebit += floatval($e['debit']);
        $totalCredit += floatval($e['credit']);
    }

    jsonResponse(true, [
        'entries' => $entries,
        'count' => count($entries),
        'total_debit' => $totalDebit,
        'total_credit' => $totalCredit,
        'net_balance' => ($totalDebit - $totalCredit)
    ]);
}

// POST: Add new Ledger entry (e.g. Payment Received from Customer, or Payment Paid to Vendor)
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $party_type = trim($data['party_type'] ?? 'customer');
    $party_id = intval($data['party_id'] ?? 0);
    $party_name = trim($data['party_name'] ?? '');
    $party_phone = trim($data['party_phone'] ?? '');
    $entry_type = trim($data['entry_type'] ?? 'Payment Received');
    $amount = floatval($data['amount'] ?? 0);
    $reference_no = trim($data['reference_no'] ?? '');
    $description = trim($data['description'] ?? '');
    $entry_date = trim($data['entry_date'] ?? date('Y-m-d'));

    if (empty($party_name) || $amount <= 0) {
        jsonResponse(false, [], 'Party Name and valid Amount are required.', 400);
    }

    $debit = 0.00;
    $credit = 0.00;

    // Rules:
    // If Customer pays us: credit to customer account (reduces their due balance)
    // If Customer takes goods on credit: debit to customer account
    // If We pay Vendor: debit to vendor account (reduces our payable balance)
    // If We buy from Vendor: credit to vendor account (increases our payable balance)

    if ($party_type === 'customer') {
        if ($entry_type === 'Payment Received') {
            $credit = $amount;
        } elseif ($entry_type === 'Sale' || $entry_type === 'Debit') {
            $debit = $amount;
        } else {
            $credit = $amount;
        }
    } else { // vendor
        if ($entry_type === 'Payment Paid') {
            $debit = $amount;
        } elseif ($entry_type === 'Purchase' || $entry_type === 'Credit') {
            $credit = $amount;
        } else {
            $debit = $amount;
        }
    }

    try {
        $db->beginTransaction();

        // Calculate new balance
        $currentBal = 0;
        if ($party_id > 0) {
            $table = ($party_type === 'customer') ? 'customers' : 'vendors';
            $cStmt = $db->prepare("SELECT balance_due FROM {$table} WHERE id = :id LIMIT 1");
            $cStmt->execute([':id' => $party_id]);
            $row = $cStmt->fetch();
            if ($row) $currentBal = floatval($row['balance_due']);
        }

        if ($party_type === 'customer') {
            $newBal = max(0, $currentBal + $debit - $credit);
            if ($party_id > 0) {
                $db->prepare("UPDATE customers SET balance_due = :bal WHERE id = :id")->execute([':bal' => $newBal, ':id' => $party_id]);
            }
        } else {
            $newBal = max(0, $currentBal + $credit - $debit);
            if ($party_id > 0) {
                $db->prepare("UPDATE vendors SET balance_due = :bal WHERE id = :id")->execute([':bal' => $newBal, ':id' => $party_id]);
            }
        }

        $stmt = $db->prepare("INSERT INTO ledger_entries 
            (party_type, party_id, party_name, party_phone, entry_type, debit, credit, balance, reference_no, description, entry_date)
            VALUES
            (:ptype, :pid, :pname, :pphone, :etype, :deb, :cred, :bal, :ref, :desc, :edate)");

        $stmt->execute([
            ':ptype' => $party_type,
            ':pid' => $party_id > 0 ? $party_id : null,
            ':pname' => $party_name,
            ':pphone' => $party_phone,
            ':etype' => $entry_type,
            ':deb' => $debit,
            ':cred' => $credit,
            ':bal' => $newBal,
            ':ref' => $reference_no,
            ':desc' => $description,
            ':edate' => $entry_date
        ]);

        $entry_id = $db->lastInsertId();
        $db->commit();

        jsonResponse(true, ['entry_id' => $entry_id, 'new_balance' => $newBal], 'Ledger entry recorded successfully.');

    } catch (Exception $e) {
        $db->rollBack();
        jsonResponse(false, [], 'Failed to record ledger entry: ' . $e->getMessage(), 500);
    }
}
