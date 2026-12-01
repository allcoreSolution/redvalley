<?php
/**
 * RedValley Fashion - Footer Collections Links API
 * Supports GET (public/admin), POST (create link), PUT (update link), DELETE (remove link)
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

// 1. GET: Fetch footer collections
if ($method === 'GET') {
    try {
        $includeAll = isset($_GET['all']) && $_GET['all'] == '1';
        $sql = "SELECT * FROM footer_collections " . ($includeAll ? "" : "WHERE is_active = 1 ") . "ORDER BY sort_order ASC, id ASC";
        $stmt = $db->query($sql);
        $collections = $stmt->fetchAll();

        // If table is empty, auto-seed default collections so they always show up
        if (empty($collections)) {
            $db->exec("INSERT INTO `footer_collections` (`id`, `title`, `category_slug`, `link_url`, `sort_order`, `is_active`) VALUES
            (1, 'Kurtis & Suit Sets', 'ethnic', '#products-section', 1, 1),
            (2, 'Western Maxi Dresses', 'western', '#products-section', 2, 1),
            (3, 'Satin Co-ord Sets', 'coord', '#products-section', 3, 1),
            (4, 'Men\'s Casual Shirts', 'men', '#products-section', 4, 1),
            (5, 'Designer Georgette Sarees', 'saree', '#products-section', 5, 1),
            (6, 'Flash Deals Under ₹699', 'flash', '#products-section', 6, 1)");

            $stmt = $db->query($sql);
            $collections = $stmt->fetchAll();
        }

        jsonResponse(true, ['collections' => $collections]);
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to fetch footer collections: ' . $e->getMessage(), 500);
    }
}

// 2. POST: Add new footer collection link (Admin only)
elseif ($method === 'POST') {
    checkAdminAuth();
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $title = trim($input['title'] ?? '');
    $categorySlug = trim($input['category_slug'] ?? 'all');
    $linkUrl = trim($input['link_url'] ?? '#products-section');
    $sortOrder = intval($input['sort_order'] ?? 0);
    $isActive = isset($input['is_active']) ? intval($input['is_active']) : 1;

    if (empty($title)) {
        jsonResponse(false, [], 'Collection title is required.', 400);
    }

    try {
        $stmt = $db->prepare("INSERT INTO footer_collections 
            (title, category_slug, link_url, sort_order, is_active)
            VALUES 
            (:title, :category_slug, :link_url, :sort_order, :is_active)");

        $stmt->execute([
            ':title' => $title,
            ':category_slug' => $categorySlug,
            ':link_url' => $linkUrl,
            ':sort_order' => $sortOrder,
            ':is_active' => $isActive
        ]);

        $newId = $db->lastInsertId();
        jsonResponse(true, ['collection_id' => $newId], 'Footer collection link added successfully!');
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to create footer collection: ' . $e->getMessage(), 500);
    }
}

// 3. PUT: Update footer collection link (Admin only)
elseif ($method === 'PUT') {
    checkAdminAuth();
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $id = intval($input['id'] ?? 0);
    if ($id <= 0) {
        jsonResponse(false, [], 'Valid Collection ID is required.', 400);
    }

    $title = trim($input['title'] ?? '');
    $categorySlug = trim($input['category_slug'] ?? 'all');
    $linkUrl = trim($input['link_url'] ?? '#products-section');
    $sortOrder = intval($input['sort_order'] ?? 0);
    $isActive = isset($input['is_active']) ? intval($input['is_active']) : 1;

    if (empty($title)) {
        jsonResponse(false, [], 'Collection title cannot be empty.', 400);
    }

    try {
        $stmt = $db->prepare("UPDATE footer_collections SET
            title = :title,
            category_slug = :category_slug,
            link_url = :link_url,
            sort_order = :sort_order,
            is_active = :is_active
            WHERE id = :id");

        $stmt->execute([
            ':title' => $title,
            ':category_slug' => $categorySlug,
            ':link_url' => $linkUrl,
            ':sort_order' => $sortOrder,
            ':is_active' => $isActive,
            ':id' => $id
        ]);

        jsonResponse(true, [], 'Footer collection link updated successfully!');
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to update footer collection: ' . $e->getMessage(), 500);
    }
}

// 4. DELETE: Remove footer collection link (Admin only)
elseif ($method === 'DELETE') {
    checkAdminAuth();
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id <= 0) {
        jsonResponse(false, [], 'Valid Collection ID is required.', 400);
    }

    try {
        $stmt = $db->prepare("DELETE FROM footer_collections WHERE id = :id");
        $stmt->execute([':id' => $id]);
        jsonResponse(true, [], 'Footer collection link deleted successfully.');
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to delete collection: ' . $e->getMessage(), 500);
    }
} else {
    jsonResponse(false, [], 'Method not allowed.', 405);
}
