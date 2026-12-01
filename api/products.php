<?php
/**
 * RedValley Fashion - Products API
 * Supports GET (list/filter), POST (create), PUT (update), DELETE
 */

session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../database/db.php';

function jsonResponse($success, $data = [], $message = '', $code = 200) {
    http_response_code($code);
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}

function checkAdminAuth() {
    if (empty($_SESSION['admin_logged_in'])) {
        jsonResponse(false, [], 'Unauthorized. Admin login required.', 401);
    }
}

$db = getDB();
$method = $_SERVER['REQUEST_METHOD'];

// GET: Fetch products list or single product
if ($method === 'GET') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;
    $category = $_GET['category'] ?? null;
    $search = $_GET['search'] ?? null;
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;

    if ($id) {
        $stmt = $db->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $product = $stmt->fetch();
        if ($product) {
            $product['sizes'] = array_map('trim', explode(',', $product['sizes']));
            jsonResponse(true, ['product' => $product]);
        } else {
            jsonResponse(false, [], 'Product not found.', 404);
        }
    }

    $query = "SELECT * FROM products WHERE is_active = 1";
    $params = [];

    if ($category && $category !== 'all') {
        if ($category === 'bestseller') {
            $query .= " AND (badge = 'bestseller' OR rating >= 4.8)";
        } elseif ($category === 'flash') {
            $query .= " AND price <= 699";
        } elseif ($category === 'amazon') {
            $query .= " AND (badge = 'amazon' OR marketplace_choice LIKE '%Amazon%')";
        } elseif ($category === 'flipkart') {
            $query .= " AND (badge = 'flipkart' OR marketplace_choice LIKE '%Flipkart%')";
        } else {
            $query .= " AND category = :category";
            $params[':category'] = $category;
        }
    }

    if ($search) {
        $query .= " AND (title LIKE :search OR fabric LIKE :search OR description LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }

    $query .= " ORDER BY id ASC LIMIT " . $limit;
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    foreach ($products as &$p) {
        $p['sizes'] = array_map('trim', explode(',', $p['sizes']));
    }

    jsonResponse(true, ['products' => $products, 'total' => count($products)]);
}

// POST: Add new product (Admin Only)
elseif ($method === 'POST') {
    checkAdminAuth();
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $title = trim($data['title'] ?? '');
    $category = trim($data['category'] ?? 'ethnic');
    $price = floatval($data['price'] ?? 0);
    $cost_price = floatval($data['cost_price'] ?? 0);
    $mrp = floatval($data['mrp'] ?? 0);
    $vendor_id = isset($data['vendor_id']) && intval($data['vendor_id']) > 0 ? intval($data['vendor_id']) : null;
    $primary_image = trim($data['primary_image'] ?? '');
    $secondary_image = trim($data['secondary_image'] ?? $primary_image);
    $sizes = trim($data['sizes'] ?? 'S, M, L, XL');
    $fabric = trim($data['fabric'] ?? '');
    $description = trim($data['description'] ?? '');
    $stock_count = intval($data['stock_count'] ?? 50);
    $badge = trim($data['badge'] ?? 'bestseller');
    $badge_text = trim($data['badge_text'] ?? 'Bestseller');
    $amazon_link = trim($data['amazon_link'] ?? 'https://www.amazon.in');
    $flipkart_link = trim($data['flipkart_link'] ?? 'https://www.flipkart.com');

    if (empty($title) || $price <= 0 || empty($primary_image)) {
        jsonResponse(false, [], 'Product title, valid price, and image are required.', 400);
    }

    $stmt = $db->prepare("INSERT INTO products 
        (title, brand, category, price, cost_price, mrp, vendor_id, primary_image, secondary_image, sizes, fabric, description, stock_count, badge, badge_text, amazon_link, flipkart_link)
        VALUES 
        (:title, 'RedValley', :category, :price, :cost_price, :mrp, :vendor_id, :primary_image, :secondary_image, :sizes, :fabric, :description, :stock_count, :badge, :badge_text, :amazon_link, :flipkart_link)");

    $stmt->execute([
        ':title' => $title,
        ':category' => $category,
        ':price' => $price,
        ':cost_price' => $cost_price,
        ':mrp' => $mrp > 0 ? $mrp : ($price * 2),
        ':vendor_id' => $vendor_id,
        ':primary_image' => $primary_image,
        ':secondary_image' => $secondary_image,
        ':sizes' => $sizes,
        ':fabric' => $fabric,
        ':description' => $description,
        ':stock_count' => $stock_count,
        ':badge' => $badge,
        ':badge_text' => $badge_text,
        ':amazon_link' => $amazon_link,
        ':flipkart_link' => $flipkart_link
    ]);

    $newId = $db->lastInsertId();
    jsonResponse(true, ['product_id' => $newId], 'Product added successfully.');
}

// PUT: Update product (Admin Only)
elseif ($method === 'PUT') {
    checkAdminAuth();
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id'] ?? 0);

    if ($id <= 0) {
        jsonResponse(false, [], 'Valid product ID is required.', 400);
    }

    $fields = ['title', 'category', 'price', 'cost_price', 'mrp', 'vendor_id', 'stock_count', 'fabric', 'description', 'primary_image', 'secondary_image', 'sizes', 'badge', 'badge_text', 'is_active'];
    $updates = [];
    $params = [':id' => $id];

    foreach ($fields as $f) {
        if (isset($data[$f])) {
            $updates[] = "`$f` = :$f";
            $params[":$f"] = $data[$f];
        }
    }

    if (empty($updates)) {
        jsonResponse(false, [], 'No fields to update.', 400);
    }

    $sql = "UPDATE products SET " . implode(', ', $updates) . " WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    jsonResponse(true, [], 'Product updated successfully.');
}

// DELETE: Remove product (Admin Only)
elseif ($method === 'DELETE') {
    checkAdminAuth();
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id <= 0) {
        jsonResponse(false, [], 'Valid product ID is required.', 400);
    }

    $stmt = $db->prepare("UPDATE products SET is_active = 0 WHERE id = :id");
    $stmt->execute([':id' => $id]);

    jsonResponse(true, [], 'Product deleted successfully.');
}
