<?php
/**
 * RedValley Fashion - Hero Slider API
 * Supports GET (public/admin), POST (create slide), PUT (update slide), DELETE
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

// 1. GET: Fetch slides
if ($method === 'GET') {
    try {
        $includeAll = isset($_GET['all']) && $_GET['all'] == '1';
        $sql = "SELECT *, bg_image AS image_url, slide_order AS sort_order FROM hero_slides " . ($includeAll ? "" : "WHERE is_active = 1 ") . "ORDER BY slide_order ASC, id ASC";
        $stmt = $db->query($sql);
        $slides = $stmt->fetchAll();

        // If table is empty, auto-seed default slides so they always show up
        if (empty($slides)) {
            $db->exec("INSERT INTO `hero_slides` (`id`, `slide_order`, `badge_text`, `title`, `description`, `bg_image`, `btn1_text`, `btn1_link`, `btn2_text`, `btn2_link`, `is_active`) VALUES
            (1, 1, 'Certified 100% Genuine Designer Fashion', 'RedValley <span class=\"gradient-text\">Signature</span> Festive & Streetwear', 'Upgrade your everyday wardrobe with our trending Kurtis, stylish Western Co-ords & Men\'s Formals. Also order with lightning-fast delivery via Amazon Prime & Flipkart Assured!', 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1800&q=80', 'Explore RedValley Collection', '#products-section', 'Buy on Amazon & Flipkart', '#marketplace-section', 1),
            (2, 2, 'Trending Festive & Everyday Styles at Factory Direct Prices', 'Budget Friendly <span class=\"gradient-text\">Luxury Everyday</span> Looks', 'Pure Cotton Anarkalis, Chikankari sets, and Designer Satin Westerns starting at just ₹499. Verified genuine fabrics.', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1800&q=80', 'Shop Trending Ethnic Wear', '#products-section', 'View Verified Reviews', '#marketplace-section', 1)");

            $stmt = $db->query($sql);
            $slides = $stmt->fetchAll();
        }

        jsonResponse(true, ['slides' => $slides]);
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to fetch hero slides: ' . $e->getMessage(), 500);
    }
}

// 2. POST: Add new slide (Admin only)
elseif ($method === 'POST') {
    checkAdminAuth();
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $title = trim($input['title'] ?? '');
    $description = trim($input['description'] ?? '');
    $bgImage = trim($input['bg_image'] ?? $input['image_url'] ?? '');
    $badgeText = trim($input['badge_text'] ?? 'Certified 100% Genuine Designer Fashion');
    $btn1Text = trim($input['btn1_text'] ?? 'Explore Collection');
    $btn1Link = trim($input['btn1_link'] ?? '#products-section');
    $btn2Text = trim($input['btn2_text'] ?? 'Buy on Amazon & Flipkart');
    $btn2Link = trim($input['btn2_link'] ?? '#marketplace-section');
    $slideOrder = intval($input['slide_order'] ?? $input['sort_order'] ?? 1);
    $isActive = isset($input['is_active']) ? intval($input['is_active']) : 1;

    if (empty($title) || empty($bgImage)) {
        jsonResponse(false, [], 'Slide title and background image URL are required.', 400);
    }

    try {
        $stmt = $db->prepare("INSERT INTO hero_slides 
            (slide_order, badge_text, title, description, bg_image, btn1_text, btn1_link, btn2_text, btn2_link, is_active)
            VALUES 
            (:slide_order, :badge_text, :title, :description, :bg_image, :btn1_text, :btn1_link, :btn2_text, :btn2_link, :is_active)");

        $stmt->execute([
            ':slide_order' => $slideOrder,
            ':badge_text' => $badgeText,
            ':title' => $title,
            ':description' => $description,
            ':bg_image' => $bgImage,
            ':btn1_text' => $btn1Text,
            ':btn1_link' => $btn1Link,
            ':btn2_text' => $btn2Text,
            ':btn2_link' => $btn2Link,
            ':is_active' => $isActive
        ]);

        $newId = $db->lastInsertId();
        jsonResponse(true, ['slide_id' => $newId], 'Hero slide added successfully!');
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to create slide: ' . $e->getMessage(), 500);
    }
}

// 3. PUT: Update slide (Admin only)
elseif ($method === 'PUT') {
    checkAdminAuth();
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $id = intval($input['id'] ?? 0);
    if ($id <= 0) {
        jsonResponse(false, [], 'Valid Slide ID is required.', 400);
    }

    $title = trim($input['title'] ?? '');
    $description = trim($input['description'] ?? '');
    $bgImage = trim($input['bg_image'] ?? $input['image_url'] ?? '');
    $badgeText = trim($input['badge_text'] ?? '');
    $btn1Text = trim($input['btn1_text'] ?? '');
    $btn1Link = trim($input['btn1_link'] ?? '');
    $btn2Text = trim($input['btn2_text'] ?? '');
    $btn2Link = trim($input['btn2_link'] ?? '');
    $slideOrder = intval($input['slide_order'] ?? $input['sort_order'] ?? 1);
    $isActive = isset($input['is_active']) ? intval($input['is_active']) : 1;

    try {
        $stmt = $db->prepare("UPDATE hero_slides SET
            slide_order = :slide_order,
            badge_text = :badge_text,
            title = :title,
            description = :description,
            bg_image = :bg_image,
            btn1_text = :btn1_text,
            btn1_link = :btn1_link,
            btn2_text = :btn2_text,
            btn2_link = :btn2_link,
            is_active = :is_active
            WHERE id = :id");

        $stmt->execute([
            ':slide_order' => $slideOrder,
            ':badge_text' => $badgeText,
            ':title' => $title,
            ':description' => $description,
            ':bg_image' => $bgImage,
            ':btn1_text' => $btn1Text,
            ':btn1_link' => $btn1Link,
            ':btn2_text' => $btn2Text,
            ':btn2_link' => $btn2Link,
            ':is_active' => $isActive,
            ':id' => $id
        ]);

        jsonResponse(true, [], 'Hero slide updated successfully!');
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to update slide: ' . $e->getMessage(), 500);
    }
}

// 4. DELETE: Remove slide (Admin only)
elseif ($method === 'DELETE') {
    checkAdminAuth();
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id <= 0) {
        jsonResponse(false, [], 'Valid Slide ID is required.', 400);
    }

    try {
        $stmt = $db->prepare("DELETE FROM hero_slides WHERE id = :id");
        $stmt->execute([':id' => $id]);
        jsonResponse(true, [], 'Hero slide deleted successfully!');
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to delete slide: ' . $e->getMessage(), 500);
    }
} else {
    jsonResponse(false, [], 'Method not allowed.', 405);
}
