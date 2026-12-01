<?php
/**
 * RedValley Fashion - Website Settings & CMS Content API
 * Supports GET (public/admin) and POST/PUT (admin update with logo upload)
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

// 1. GET: Fetch website settings
if ($method === 'GET') {
    try {
        $stmt = $db->query("SELECT * FROM site_settings WHERE id = 1 LIMIT 1");
        $settings = $stmt->fetch();
        if (!$settings) {
            // Default fallback
            $settings = [
                'id' => 1,
                'store_name' => 'RedValley',
                'tagline' => 'FASHION • INDIA',
                'logo_url' => 'redvalley_logo.png',
                'phone' => '9935904494',
                'whatsapp_number' => '9935904494',
                'email' => 'kpyadav755@gmail.com',
                'address' => 'Plot no 14, shagun vihar colony near Amrai gaon, takrohi bazar, indra nagar lucknow 226028',
                'announcement_badge' => 'FESTIVE MEGA SALE',
                'announcement_text' => 'Flat 40% OFF Festive Drops • Also on Amazon Prime & Flipkart Assured with 1-Day Delivery!',
                'primary_coupon' => 'REDVALLEY20',
                'coupon_discount_text' => 'Flat 20% OFF',
                'hero_title' => 'RedValley Signature Festive & Streetwear',
                'hero_desc' => 'Upgrade your everyday wardrobe with our trending Kurtis, stylish Western Co-ords & Men\'s Formals.',
                'amazon_url' => 'https://www.amazon.in',
                'flipkart_url' => 'https://www.flipkart.com',
                'meesho_url' => 'https://www.meesho.com'
            ];
        }
        jsonResponse(true, ['settings' => $settings]);
    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to fetch settings: ' . $e->getMessage(), 500);
    }
}

// 2. POST / PUT: Update website settings (Admin only)
elseif ($method === 'POST' || $method === 'PUT') {
    checkAdminAuth();

    // Support both multipart/form-data (for logo upload) and application/json
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (strpos($contentType, 'application/json') !== false) {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
    } else {
        $input = $_POST;
    }

    // Fetch current settings first to support partial updates across different admin tabs
    $curr = $db->query("SELECT * FROM site_settings WHERE id = 1 LIMIT 1")->fetch() ?: [];

    // Handle logo image upload if provided
    $logoUrl = trim($input['logo_url'] ?? '');
    if (!empty($_FILES['logo_file']['name']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['logo_file']['tmp_name'];
        $fileName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($_FILES['logo_file']['name']));
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['png', 'jpg', 'jpeg', 'webp', 'svg'];

        if (in_array($ext, $allowed)) {
            $destName = 'logo_' . time() . '.' . $ext;
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            if (move_uploaded_file($fileTmp, $uploadDir . $destName)) {
                $logoUrl = 'uploads/' . $destName;
            }
        }
    }
    if (empty($logoUrl)) {
        $logoUrl = $curr['logo_url'] ?? 'redvalley_logo.png';
    }

    $storeName = isset($input['store_name']) ? trim($input['store_name']) : ($curr['store_name'] ?? 'RedValley');
    $tagline = isset($input['tagline']) ? trim($input['tagline']) : ($curr['tagline'] ?? 'FASHION • INDIA');
    $phone = isset($input['phone']) ? trim($input['phone']) : ($curr['phone'] ?? '9935904494');
    $whatsapp = isset($input['whatsapp_number']) ? trim($input['whatsapp_number']) : ($curr['whatsapp_number'] ?? '9935904494');
    $email = isset($input['email']) ? trim($input['email']) : ($curr['email'] ?? 'kpyadav755@gmail.com');
    $address = isset($input['address']) ? trim($input['address']) : ($curr['address'] ?? '');
    $announcementBadge = isset($input['announcement_badge']) ? trim($input['announcement_badge']) : ($curr['announcement_badge'] ?? 'FESTIVE MEGA SALE');
    $announcementText = isset($input['announcement_text']) ? trim($input['announcement_text']) : ($curr['announcement_text'] ?? '');
    $primaryCoupon = isset($input['primary_coupon']) ? trim($input['primary_coupon']) : ($curr['primary_coupon'] ?? 'REDVALLEY20');
    $couponDiscountText = isset($input['coupon_discount_text']) ? trim($input['coupon_discount_text']) : ($curr['coupon_discount_text'] ?? 'Flat 20% OFF');
    $heroTitle = isset($input['hero_title']) ? trim($input['hero_title']) : ($curr['hero_title'] ?? '');
    $heroDesc = isset($input['hero_desc']) ? trim($input['hero_desc']) : ($curr['hero_desc'] ?? '');
    $amazonUrl = isset($input['amazon_url']) ? trim($input['amazon_url']) : ($curr['amazon_url'] ?? 'https://www.amazon.in');
    $flipkartUrl = isset($input['flipkart_url']) ? trim($input['flipkart_url']) : ($curr['flipkart_url'] ?? 'https://www.flipkart.com');
    $meeshoUrl = isset($input['meesho_url']) ? trim($input['meesho_url']) : ($curr['meesho_url'] ?? 'https://www.meesho.com');

    // Toggles (Active / Inactive)
    $announcementActive = isset($input['announcement_active']) ? intval($input['announcement_active']) : ($curr['announcement_active'] ?? 1);
    $couponActive = isset($input['coupon_active']) ? intval($input['coupon_active']) : ($curr['coupon_active'] ?? 1);
    $flashDealActive = isset($input['flash_deal_active']) ? intval($input['flash_deal_active']) : ($curr['flash_deal_active'] ?? 1);

    // Footer & Socials
    $footerBio = isset($input['footer_bio']) ? trim($input['footer_bio']) : ($curr['footer_bio'] ?? 'RedValley Fashion brings you modern, trendsetting ethnic and contemporary fashion. Built with love in India, crafted for the global Indian.');
    $footerTiming = isset($input['footer_timing']) ? trim($input['footer_timing']) : ($curr['footer_timing'] ?? 'Mon - Sat: 9:00 AM - 8:00 PM');
    $socialInstagram = isset($input['social_instagram']) ? trim($input['social_instagram']) : ($curr['social_instagram'] ?? 'https://instagram.com');
    $socialFacebook = isset($input['social_facebook']) ? trim($input['social_facebook']) : ($curr['social_facebook'] ?? 'https://facebook.com');
    $socialPinterest = isset($input['social_pinterest']) ? trim($input['social_pinterest']) : ($curr['social_pinterest'] ?? 'https://pinterest.com');
    $socialYoutube = isset($input['social_youtube']) ? trim($input['social_youtube']) : ($curr['social_youtube'] ?? 'https://youtube.com');
    $socialTwitter = isset($input['social_twitter']) ? trim($input['social_twitter']) : ($curr['social_twitter'] ?? 'https://twitter.com');
    $copyrightText = isset($input['copyright_text']) ? trim($input['copyright_text']) : ($curr['copyright_text'] ?? '© 2026 RedValley Fashion. All Rights Reserved. Products proudly listed on RedValleyFashion.com, Amazon.in & Flipkart.com.');

    try {

        $stmt = $db->prepare("UPDATE site_settings SET
            store_name = :store_name,
            tagline = :tagline,
            logo_url = :logo_url,
            phone = :phone,
            whatsapp_number = :whatsapp_number,
            email = :email,
            address = :address,
            announcement_badge = :announcement_badge,
            announcement_text = :announcement_text,
            primary_coupon = :primary_coupon,
            coupon_discount_text = :coupon_discount_text,
            hero_title = :hero_title,
            hero_desc = :hero_desc,
            amazon_url = :amazon_url,
            flipkart_url = :flipkart_url,
            meesho_url = :meesho_url,
            announcement_active = :announcement_active,
            coupon_active = :coupon_active,
            flash_deal_active = :flash_deal_active,
            footer_bio = :footer_bio,
            footer_timing = :footer_timing,
            social_instagram = :social_instagram,
            social_facebook = :social_facebook,
            social_pinterest = :social_pinterest,
            social_youtube = :social_youtube,
            social_twitter = :social_twitter,
            copyright_text = :copyright_text
            WHERE id = 1");

        $stmt->execute([
            ':store_name' => $storeName,
            ':tagline' => $tagline,
            ':logo_url' => $logoUrl,
            ':phone' => $phone,
            ':whatsapp_number' => $whatsapp,
            ':email' => $email,
            ':address' => $address,
            ':announcement_badge' => $announcementBadge,
            ':announcement_text' => $announcementText,
            ':primary_coupon' => $primaryCoupon,
            ':coupon_discount_text' => $couponDiscountText,
            ':hero_title' => $heroTitle,
            ':hero_desc' => $heroDesc,
            ':amazon_url' => $amazonUrl,
            ':flipkart_url' => $flipkartUrl,
            ':meesho_url' => $meeshoUrl,
            ':announcement_active' => $announcementActive,
            ':coupon_active' => $couponActive,
            ':flash_deal_active' => $flashDealActive,
            ':footer_bio' => $footerBio,
            ':footer_timing' => $footerTiming,
            ':social_instagram' => $socialInstagram,
            ':social_facebook' => $socialFacebook,
            ':social_pinterest' => $socialPinterest,
            ':social_youtube' => $socialYoutube,
            ':social_twitter' => $socialTwitter,
            ':copyright_text' => $copyrightText
        ]);

        jsonResponse(true, ['logo_url' => $logoUrl], 'Website content & settings updated successfully!');

    } catch (PDOException $e) {
        jsonResponse(false, [], 'Failed to update settings: ' . $e->getMessage(), 500);
    }
} else {
    jsonResponse(false, [], 'Method not allowed.', 405);
}
