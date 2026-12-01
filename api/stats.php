<?php
/**
 * RedValley Fashion - Executive Store Analytics & Metrics API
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

try {
    // 1. Sales & Enquiries Summary
    $salesQuery = $db->query("SELECT 
        COUNT(*) as total_enquiries,
        COALESCE(SUM(CASE WHEN status != 'Cancelled' THEN total_amount ELSE 0 END), 0) as total_sales,
        COALESCE(SUM(CASE WHEN status = 'New Enquiry' THEN 1 ELSE 0 END), 0) as pending_enquiries,
        COALESCE(SUM(CASE WHEN status = 'Order Confirmed' OR status = 'Dispatched' THEN 1 ELSE 0 END), 0) as active_orders,
        COALESCE(SUM(CASE WHEN status = 'Delivered' THEN total_amount ELSE 0 END), 0) as delivered_sales
        FROM enquiries");
    $salesStats = $salesQuery->fetch();

    // 2. Purchases Summary
    $purchasesQuery = $db->query("SELECT 
        COUNT(*) as total_bills,
        COALESCE(SUM(total_amount), 0) as total_purchases,
        COALESCE(SUM(paid_amount), 0) as total_paid_purchases,
        COALESCE(SUM(balance_due), 0) as total_vendor_due
        FROM purchases");
    $purchasesStats = $purchasesQuery->fetch();

    // 3. Customers Summary
    $custQuery = $db->query("SELECT 
        COUNT(*) as total_customers,
        COALESCE(SUM(balance_due), 0) as total_customer_receivable
        FROM customers");
    $custStats = $custQuery->fetch();

    // 4. Vendors Summary
    $vendorQuery = $db->query("SELECT 
        COUNT(*) as total_vendors,
        COALESCE(SUM(balance_due), 0) as total_vendor_payable
        FROM vendors");
    $vendorStats = $vendorQuery->fetch();

    // 5. Products & Inventory Health
    $prodQuery = $db->query("SELECT 
        COUNT(*) as total_products,
        COALESCE(SUM(CASE WHEN stock_count <= 5 THEN 1 ELSE 0 END), 0) as low_stock_count,
        COALESCE(SUM(stock_count), 0) as total_units_in_stock,
        COALESCE(SUM(stock_count * cost_price), 0) as inventory_valuation
        FROM products WHERE is_active = 1");
    $prodStats = $prodQuery->fetch();

    // 6. Recent Enquiries (Last 6)
    $recentEnqQuery = $db->query("SELECT id, enquiry_number, customer_name, customer_phone, city, product_name, selected_size, quantity, total_amount, contact_preference, source, status, created_at 
        FROM enquiries ORDER BY id DESC LIMIT 6");
    $recentEnquiries = $recentEnqQuery->fetchAll();

    // 7. Recent Khata Ledger Entries (Last 6)
    $recentLedgerQuery = $db->query("SELECT id, party_type, party_name, entry_type, debit, credit, balance, reference_no, description, entry_date 
        FROM ledger_entries ORDER BY id DESC LIMIT 6");
    $recentLedger = $recentLedgerQuery->fetchAll();

    // Calculate gross profit
    $totalSales = floatval($salesStats['total_sales']);
    $totalPurchases = floatval($purchasesStats['total_purchases']);
    $grossProfit = max(0, $totalSales - ($totalPurchases * 0.45)); // Estimated gross margin

    jsonResponse(true, [
        'sales' => [
            'total_sales' => $totalSales,
            'total_enquiries' => intval($salesStats['total_enquiries']),
            'pending_enquiries' => intval($salesStats['pending_enquiries']),
            'active_orders' => intval($salesStats['active_orders'])
        ],
        'purchases' => [
            'total_purchases' => $totalPurchases,
            'total_bills' => intval($purchasesStats['total_bills']),
            'total_paid' => floatval($purchasesStats['total_paid_purchases']),
            'vendor_due' => floatval($purchasesStats['total_vendor_due'])
        ],
        'receivables' => floatval($custStats['total_customer_receivable']),
        'payables' => floatval($vendorStats['total_vendor_payable']),
        'total_customers' => intval($custStats['total_customers']),
        'total_vendors' => intval($vendorStats['total_vendors']),
        'products' => [
            'total_count' => intval($prodStats['total_products']),
            'low_stock_count' => intval($prodStats['low_stock_count']),
            'total_units' => intval($prodStats['total_units_in_stock']),
            'valuation' => floatval($prodStats['inventory_valuation'])
        ],
        'gross_profit' => $grossProfit,
        'recent_enquiries' => $recentEnquiries,
        'recent_ledger' => $recentLedger
    ]);

} catch (PDOException $e) {
    jsonResponse(false, [], 'Failed to fetch analytics: ' . $e->getMessage(), 500);
}
