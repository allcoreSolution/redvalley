<?php
/**
 * RedValley Fashion - Product Categories API
 * Supports GET (public/admin), POST (create), PUT (update), DELETE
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

// 1. GET: List categories
if ($method === 'GET') {
    try {
        $includeAll = isset($_GET['all']) && $_GET['all'] == '1';
        $sql = "SELECT * FROM categories " . ($includeAll ? "" : "WHERE is_active = 1 ") . "ORDER BY sort_order ASC, id ASC";
        $stmt = $db->query($sql);
        $categories = $stmt->fetchAll();
        jsonResponse(true, ['categories' => $categories]);
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to fetch categories: ' . $e->getMessage(), 500);
    }
}

// 2. POST: Add category (Admin only)
elseif ($method === 'POST') {
    checkAdminAuth();
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $name = trim($input['name'] ?? '');
    $slug = trim($input['slug'] ?? '');
    $offerText = trim($input['offer_text'] ?? 'Special Offer');
    $imageUrl = trim($input['image_url'] ?? '');
    $badgePill = trim($input['badge_pill'] ?? '');
    $sortOrder = intval($input['sort_order'] ?? 0);

    if (empty($name)) {
        jsonResponse(false, [], 'Category name is required.', 400);
    }

    if (empty($slug)) {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name));
    }

    if (empty($imageUrl)) {
        $imageUrl = 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=300&q=80';
    }

    try {
        // Check duplicate slug
        $chk = $db->prepare("SELECT id FROM categories WHERE slug = :slug LIMIT 1");
        $chk->execute([':slug' => $slug]);
        if ($chk->fetch()) {
            $slug .= '-' . mt_rand(10, 99);
        }

        $stmt = $db->prepare("INSERT INTO categories (name, slug, offer_text, image_url, badge_pill, sort_order, is_active)
                              VALUES (:name, :slug, :offer_text, :image_url, :badge_pill, :sort_order, 1)");
        $stmt->execute([
            ':name' => $name,
            ':slug' => $slug,
            ':offer_text' => $offerText,
            ':image_url' => $imageUrl,
            ':badge_pill' => $badgePill,
            ':sort_order' => $sortOrder
        ]);

        $newId = $db->lastInsertId();
        jsonResponse(true, ['category_id' => $newId], 'Category added successfully!');
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to add category: ' . $e->getMessage(), 500);
    }
}

// 3. PUT: Update category (Admin only)
elseif ($method === 'PUT') {
    checkAdminAuth();
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $id = intval($input['id'] ?? 0);
    if ($id <= 0) {
        jsonResponse(false, [], 'Valid Category ID is required.', 400);
    }

    $name = trim($input['name'] ?? '');
    $slug = trim($input['slug'] ?? '');
    $offerText = trim($input['offer_text'] ?? '');
    $imageUrl = trim($input['image_url'] ?? '');
    $badgePill = trim($input['badge_pill'] ?? '');
    $sortOrder = intval($input['sort_order'] ?? 0);
    $isActive = isset($input['is_active']) ? intval($input['is_active']) : 1;

    try {
        $stmt = $db->prepare("UPDATE categories SET 
            name = :name, 
            slug = :slug, 
            offer_text = :offer_text, 
            image_url = :image_url, 
            badge_pill = :badge_pill, 
            sort_order = :sort_order, 
            is_active = :is_active 
            WHERE id = :id");
        $stmt->execute([
            ':name' => $name,
            ':slug' => $slug,
            ':offer_text' => $offerText,
            ':image_url' => $imageUrl,
            ':badge_pill' => $badgePill,
            ':sort_order' => $sortOrder,
            ':is_active' => $isActive,
            ':id' => $id
        ]);

        jsonResponse(true, [], 'Category updated successfully!');
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to update category: ' . $e->getMessage(), 500);
    }
}

// 4. DELETE: Remove category (Admin only)
elseif ($method === 'DELETE') {
    checkAdminAuth();
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id <= 0) {
        jsonResponse(false, [], 'Valid Category ID is required.', 400);
    }

    try {
        $stmt = $db->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        jsonResponse(true, [], 'Category deleted successfully!');
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to delete category: ' . $e->getMessage(), 500);
    }
} else {
    jsonResponse(false, [], 'Method not allowed.', 405);
}
