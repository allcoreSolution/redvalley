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
            $product['sizes'] = array_map('trim', explode(',', $product['sizes'] ?? 'M, L, XL'));
            $product['colors_list'] = array_filter(array_map('trim', explode(',', $product['colors'] ?? 'Black, Blue')));
            $galleryDecoded = !empty($product['gallery_images']) ? json_decode($product['gallery_images'], true) : [];
            $product['gallery_images_list'] = is_array($galleryDecoded) ? array_values(array_filter(array_map('trim', $galleryDecoded))) : [];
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
            $query .= " AND price <= 350";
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
        $query .= " AND (title LIKE :search OR sku LIKE :search OR colors LIKE :search OR fabric LIKE :search OR description LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }

    $query .= " ORDER BY id ASC LIMIT " . $limit;
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    foreach ($products as &$p) {
        $p['sizes'] = array_map('trim', explode(',', $p['sizes'] ?? 'M, L, XL'));
        $p['colors_list'] = array_filter(array_map('trim', explode(',', $p['colors'] ?? 'Black, Blue')));
        $galleryDecoded = !empty($p['gallery_images']) ? json_decode($p['gallery_images'], true) : [];
        $p['gallery_images_list'] = is_array($galleryDecoded) ? array_values(array_filter(array_map('trim', $galleryDecoded))) : [];
    }

    jsonResponse(true, ['products' => $products, 'total' => count($products)]);
}

// POST: Upload photo OR Add new product (Admin Only)
elseif ($method === 'POST') {
    checkAdminAuth();

    // Support multipart image upload for real product shoots
    if (isset($_POST['action']) && $_POST['action'] === 'upload_image') {
        if (empty($_FILES['image_file']['name']) || $_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
            jsonResponse(false, [], 'Please select a valid image file to upload.', 400);
        }
        $fileTmp = $_FILES['image_file']['tmp_name'];
        $baseName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($_FILES['image_file']['name']));
        $ext = strtolower(pathinfo($baseName, PATHINFO_EXTENSION));
        $allowed = ['png', 'jpg', 'jpeg', 'webp'];
        if (!in_array($ext, $allowed)) {
            jsonResponse(false, [], 'Only JPG, PNG, and WEBP images are supported.', 400);
        }
        $uploadDir = __DIR__ . '/../uploads/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $destName = 'prod_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
        if (move_uploaded_file($fileTmp, $uploadDir . $destName)) {
            jsonResponse(true, ['image_url' => 'uploads/products/' . $destName], 'Product image uploaded successfully!');
        } else {
            jsonResponse(false, [], 'Failed to save uploaded image on server.', 500);
        }
    }

    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $title = trim($data['title'] ?? '');
    $sku = trim($data['sku'] ?? '');
    $category = trim($data['category'] ?? 'track-pants');
    $price = floatval($data['price'] ?? 0);
    $cost_price = floatval($data['cost_price'] ?? 0);
    $mrp = floatval($data['mrp'] ?? 0);
    $vendor_id = isset($data['vendor_id']) && intval($data['vendor_id']) > 0 ? intval($data['vendor_id']) : null;
    $primary_image = trim($data['primary_image'] ?? '');
    $secondary_image = trim($data['secondary_image'] ?? '') ?: $primary_image;
    $back_image = trim($data['back_image'] ?? '');
    $catalog_image = trim($data['catalog_image'] ?? '');
    $rawGallery = $data['gallery_images'] ?? [];
    if (is_string($rawGallery)) {
        $decoded = json_decode($rawGallery, true);
        $rawGallery = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $rawGallery)));
    }
    $gallery_images = json_encode(array_values(array_filter(array_map('trim', is_array($rawGallery) ? $rawGallery : []))));
    $sizes = trim($data['sizes'] ?? 'M, L, XL, XXL');
    $colors = trim($data['colors'] ?? 'Black, Blue');
    $fabric = trim($data['fabric'] ?? '');
    $weight = trim($data['weight'] ?? '');
    $dimensions = trim($data['dimensions'] ?? '');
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
        (title, brand, sku, category, price, cost_price, mrp, vendor_id, primary_image, secondary_image, back_image, catalog_image, gallery_images, sizes, colors, fabric, weight, dimensions, description, stock_count, badge, badge_text, amazon_link, flipkart_link)
        VALUES 
        (:title, 'RedValley', :sku, :category, :price, :cost_price, :mrp, :vendor_id, :primary_image, :secondary_image, :back_image, :catalog_image, :gallery_images, :sizes, :colors, :fabric, :weight, :dimensions, :description, :stock_count, :badge, :badge_text, :amazon_link, :flipkart_link)");

    $stmt->execute([
        ':title' => $title,
        ':sku' => $sku,
        ':category' => $category,
        ':price' => $price,
        ':cost_price' => $cost_price,
        ':mrp' => $mrp > 0 ? $mrp : ($price * 2),
        ':vendor_id' => $vendor_id,
        ':primary_image' => $primary_image,
        ':secondary_image' => $secondary_image,
        ':back_image' => $back_image,
        ':catalog_image' => $catalog_image,
        ':gallery_images' => $gallery_images,
        ':sizes' => $sizes,
        ':colors' => $colors,
        ':fabric' => $fabric,
        ':weight' => $weight,
        ':dimensions' => $dimensions,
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

    if (isset($data['gallery_images']) && is_array($data['gallery_images'])) {
        $data['gallery_images'] = json_encode(array_values(array_filter(array_map('trim', $data['gallery_images']))));
    }

    $fields = ['title', 'sku', 'category', 'price', 'cost_price', 'mrp', 'vendor_id', 'stock_count', 'fabric', 'weight', 'dimensions', 'colors', 'description', 'primary_image', 'secondary_image', 'back_image', 'catalog_image', 'gallery_images', 'sizes', 'badge', 'badge_text', 'is_active'];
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
