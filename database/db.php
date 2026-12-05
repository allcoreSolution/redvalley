<?php
/**
 * RedValley Fashion - Database Connection & Self-Healing Auto-Installer
 * XAMPP MySQL PDO Connection
 */

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'redvalley_fashion_db');

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            // 1. First connect to MySQL server without database to ensure DB exists
            $dsnWithoutDb = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
            $initPdo = new PDO($dsnWithoutDb, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);

            // Create database if not exists
            $initPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            // 2. Connect directly to target database
            $dsnWithDb = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->pdo = new PDO($dsnWithDb, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);

            // 3. Ensure tables exist & seed if empty
            $this->ensureTablesAndSeed();

        } catch (PDOException $e) {
            // Return clean JSON error if invoked as an API
            if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) {
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'error' => 'Database connection failed. Please ensure XAMPP MySQL is running in XAMPP Control Panel.',
                    'details' => $e->getMessage()
                ]);
                exit;
            } else {
                die("<div style='font-family:sans-serif; padding:30px; max-width:600px; margin:50px auto; background:#fff0f3; border:2px solid #ff758f; border-radius:12px; color:#12141d;'>
                    <h2 style='color:#c9184a; margin-top:0;'>⚠️ Database Connection Error</h2>
                    <p>Unable to connect to MySQL on <code>" . DB_HOST . "</code>. Please verify that <strong>MySQL</strong> service is started in your <strong>XAMPP Control Panel</strong>.</p>
                    <p style='background:#fff; padding:10px; border-radius:6px; font-size:0.85rem; color:#555;'><code>" . htmlspecialchars($e->getMessage()) . "</code></p>
                </div>");
            }
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }

    private function ensureTablesAndSeed() {
        // 1. Ensure vendors table exists with all required columns
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS `vendors` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(150) NOT NULL,
                `company_name` VARCHAR(150) DEFAULT NULL,
                `phone` VARCHAR(20) NOT NULL,
                `email` VARCHAR(100) DEFAULT NULL,
                `city` VARCHAR(100) DEFAULT 'Surat',
                `address` TEXT DEFAULT NULL,
                `gstin` VARCHAR(30) DEFAULT NULL,
                `total_purchases` DECIMAL(12,2) DEFAULT 0.00,
                `balance_due` DECIMAL(12,2) DEFAULT 0.00,
                `notes` TEXT DEFAULT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            // Migration check: ensure all columns exist
            $venCols = [
                'company_name' => "VARCHAR(150) DEFAULT NULL",
                'phone' => "VARCHAR(20) NOT NULL",
                'email' => "VARCHAR(100) DEFAULT NULL",
                'city' => "VARCHAR(100) DEFAULT 'Surat'",
                'address' => "TEXT DEFAULT NULL",
                'gstin' => "VARCHAR(30) DEFAULT NULL",
                'total_purchases' => "DECIMAL(12,2) DEFAULT 0.00",
                'balance_due' => "DECIMAL(12,2) DEFAULT 0.00",
                'notes' => "TEXT DEFAULT NULL"
            ];
            foreach ($venCols as $cName => $cDef) {
                $chk = $this->pdo->query("SHOW COLUMNS FROM `vendors` LIKE '$cName'")->fetch();
                if (!$chk) {
                    $this->pdo->exec("ALTER TABLE `vendors` ADD COLUMN `$cName` $cDef");
                }
            }
        } catch (Exception $e) {}

        // 1b. Ensure customers table exists
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS `customers` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(150) NOT NULL,
                `phone` VARCHAR(20) NOT NULL,
                `email` VARCHAR(100) DEFAULT NULL,
                `city` VARCHAR(100) DEFAULT NULL,
                `address` TEXT DEFAULT NULL,
                `total_orders` INT DEFAULT 0,
                `total_spent` DECIMAL(12,2) DEFAULT 0.00,
                `balance_due` DECIMAL(12,2) DEFAULT 0.00,
                `notes` TEXT DEFAULT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $custCols = [
                'total_orders' => "INT DEFAULT 0",
                'total_spent' => "DECIMAL(12,2) DEFAULT 0.00",
                'balance_due' => "DECIMAL(12,2) DEFAULT 0.00",
                'notes' => "TEXT DEFAULT NULL"
            ];
            foreach ($custCols as $cName => $cDef) {
                $chk = $this->pdo->query("SHOW COLUMNS FROM `customers` LIKE '$cName'")->fetch();
                if (!$chk) {
                    $this->pdo->exec("ALTER TABLE `customers` ADD COLUMN `$cName` $cDef");
                }
            }
        } catch (Exception $e) {}

        // 1c. Ensure ledger_entries table exists
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS `ledger_entries` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `party_type` ENUM('customer', 'vendor') NOT NULL,
                `party_id` INT DEFAULT NULL,
                `party_name` VARCHAR(150) NOT NULL,
                `party_phone` VARCHAR(20) DEFAULT NULL,
                `entry_type` ENUM('Sale', 'Purchase', 'Payment Received', 'Payment Paid', 'Adjustment') NOT NULL,
                `debit` DECIMAL(12,2) DEFAULT 0.00,
                `credit` DECIMAL(12,2) DEFAULT 0.00,
                `balance` DECIMAL(12,2) DEFAULT 0.00,
                `reference_no` VARCHAR(100) DEFAULT NULL,
                `description` TEXT DEFAULT NULL,
                `entry_date` DATE NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (Exception $e) {}

        // 1d. Ensure purchases table exists
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS `purchases` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `invoice_no` VARCHAR(50) NOT NULL UNIQUE,
                `vendor_id` INT NOT NULL,
                `vendor_name` VARCHAR(150) NOT NULL,
                `total_amount` DECIMAL(12,2) NOT NULL,
                `paid_amount` DECIMAL(12,2) DEFAULT 0.00,
                `balance_due` DECIMAL(12,2) DEFAULT 0.00,
                `payment_status` VARCHAR(50) DEFAULT 'Paid',
                `purchase_date` DATE NOT NULL,
                `items_summary` TEXT DEFAULT NULL,
                `notes` TEXT DEFAULT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (Exception $e) {}

        // 1e. Ensure enquiries table exists
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS `enquiries` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `enquiry_number` VARCHAR(50) NOT NULL UNIQUE,
                `customer_name` VARCHAR(150) NOT NULL,
                `customer_phone` VARCHAR(20) NOT NULL,
                `city` VARCHAR(100) DEFAULT NULL,
                `delivery_address` TEXT DEFAULT NULL,
                `product_id` INT DEFAULT NULL,
                `product_name` VARCHAR(255) NOT NULL,
                `product_image` TEXT DEFAULT NULL,
                `selected_size` VARCHAR(50) DEFAULT 'M',
                `quantity` INT DEFAULT 1,
                `unit_price` DECIMAL(10,2) DEFAULT 0.00,
                `total_amount` DECIMAL(10,2) DEFAULT 0.00,
                `contact_preference` VARCHAR(50) DEFAULT 'Call or WhatsApp',
                `source` VARCHAR(50) DEFAULT 'Website Enquiry',
                `status` VARCHAR(50) DEFAULT 'New Enquiry',
                `payment_status` VARCHAR(50) DEFAULT 'Unpaid',
                `admin_notes` TEXT DEFAULT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (Exception $e) {}

        // 2. Ensure site_settings table exists
        try {
            $checkSettings = $this->pdo->query("SHOW TABLES LIKE 'site_settings'")->fetch();
            if (!$checkSettings) {
                $this->pdo->exec("CREATE TABLE IF NOT EXISTS `site_settings` (
                    `id` INT PRIMARY KEY DEFAULT 1,
                    `store_name` VARCHAR(150) NOT NULL DEFAULT 'RedValley',
                    `tagline` VARCHAR(150) DEFAULT 'FASHION • INDIA',
                    `logo_url` TEXT DEFAULT 'redvalley_logo.png',
                    `phone` VARCHAR(25) NOT NULL DEFAULT '9935904494',
                    `whatsapp_number` VARCHAR(25) NOT NULL DEFAULT '9935904494',
                    `email` VARCHAR(150) NOT NULL DEFAULT 'kpyadav755@gmail.com',
                    `address` TEXT DEFAULT 'Plot no 14, shagun vihar colony near Amrai gaon, takrohi bazar, indra nagar lucknow 226028',
                    `announcement_badge` VARCHAR(100) DEFAULT 'FESTIVE MEGA SALE',
                    `announcement_text` TEXT DEFAULT 'Flat 40% OFF Festive Drops • Also on Amazon Prime & Flipkart Assured with 1-Day Delivery!',
                    `primary_coupon` VARCHAR(50) DEFAULT 'REDVALLEY20',
                    `coupon_discount_text` VARCHAR(100) DEFAULT 'Flat 20% OFF',
                    `hero_title` TEXT DEFAULT 'RedValley Signature Festive & Streetwear',
                    `hero_desc` TEXT DEFAULT 'Upgrade your everyday wardrobe with our trending Kurtis, stylish Western Co-ords & Men\'s Formals.',
                    `amazon_url` VARCHAR(255) DEFAULT 'https://www.amazon.in',
                    `flipkart_url` VARCHAR(255) DEFAULT 'https://www.flipkart.com',
                    `meesho_url` VARCHAR(255) DEFAULT 'https://www.meesho.com',
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

                $this->pdo->exec("INSERT IGNORE INTO `site_settings` (`id`, `store_name`, `tagline`, `logo_url`, `phone`, `whatsapp_number`, `email`, `address`, `announcement_badge`, `announcement_text`, `primary_coupon`, `coupon_discount_text`, `hero_title`, `hero_desc`)
                VALUES (1, 'RedValley', 'FASHION • INDIA', 'redvalley_logo.png', '9935904494', '9935904494', 'kpyadav755@gmail.com', 'Plot no 14, shagun vihar colony near Amrai gaon, takrohi bazar, indra nagar lucknow 226028', 'FESTIVE MEGA SALE', 'Flat 40% OFF Festive Drops • Also on Amazon Prime & Flipkart Assured with 1-Day Delivery!', 'REDVALLEY20', 'Flat 20% OFF', 'RedValley Signature Festive & Streetwear', 'Upgrade your everyday wardrobe with our trending Kurtis, stylish Western Co-ords & Men\'s Formals.')");
            }
        } catch (Exception $e) {}

        // 3. Ensure categories table exists
        try {
            $checkCat = $this->pdo->query("SHOW TABLES LIKE 'categories'")->fetch();
            if (!$checkCat) {
                $this->pdo->exec("CREATE TABLE IF NOT EXISTS `categories` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `name` VARCHAR(100) NOT NULL,
                    `slug` VARCHAR(100) NOT NULL UNIQUE,
                    `offer_text` VARCHAR(100) DEFAULT 'Special Offer',
                    `image_url` TEXT NOT NULL,
                    `badge_pill` VARCHAR(100) DEFAULT NULL,
                    `sort_order` INT DEFAULT 0,
                    `is_active` TINYINT(1) DEFAULT 1,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

                $this->pdo->exec("INSERT IGNORE INTO `categories` (`name`, `slug`, `offer_text`, `image_url`, `badge_pill`, `sort_order`, `is_active`) VALUES
                ('Women Ethnic', 'ethnic', 'Up to 60% OFF', 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=300&q=80', 'Kurtis & Sets', 1, 1),
                ('Western Dresses', 'western', 'Starting ₹399', 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=300&q=80', 'Dresses', 2, 1),
                ('Men\'s Fashion', 'men', 'Min. 40% OFF', 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=300&q=80', 'Shirts & Formals', 3, 1),
                ('Co-ord Sets', 'coord', 'Top Trending', 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=300&q=80', 'Co-Ords', 4, 1),
                ('Festive Sarees', 'saree', 'Amazon Choice', 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=300&q=80', 'Sarees', 5, 1),
                ('Budget Deal Zone', 'flash', 'Meesho Best Value', 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=300&q=80', 'Under ₹699', 6, 1)");
            }
        } catch (Exception $e) {}

        // 4. Ensure cost_price, vendor_id, sku, colors, weight, dimensions, multi-view gallery columns exist on products table
        try {
            $prodCols = [
                'cost_price'     => "DECIMAL(10,2) DEFAULT 0.00 AFTER `price`",
                'vendor_id'      => "INT DEFAULT NULL AFTER `cost_price`",
                'sku'            => "VARCHAR(60) DEFAULT NULL AFTER `brand`",
                'colors'         => "VARCHAR(255) DEFAULT 'Black, Blue' AFTER `sizes`",
                'weight'         => "VARCHAR(60) DEFAULT NULL AFTER `fabric`",
                'dimensions'     => "VARCHAR(60) DEFAULT NULL AFTER `weight`",
                'back_image'     => "TEXT DEFAULT NULL AFTER `secondary_image`",
                'catalog_image'  => "TEXT DEFAULT NULL AFTER `back_image`",
                'gallery_images' => "TEXT DEFAULT NULL AFTER `catalog_image`"
            ];
            foreach ($prodCols as $pCol => $pDef) {
                $chk = $this->pdo->query("SHOW COLUMNS FROM `products` LIKE '$pCol'")->fetch();
                if (!$chk) {
                    $this->pdo->exec("ALTER TABLE `products` ADD COLUMN `$pCol` $pDef");
                }
            }
        } catch (Exception $e) {}

        // 5. Ensure hero_slides table exists and has initial slides
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS `hero_slides` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `slide_order` INT DEFAULT 1,
                `badge_text` VARCHAR(255) DEFAULT 'Certified 100% Genuine Designer Fashion',
                `title` TEXT NOT NULL,
                `description` TEXT NOT NULL,
                `bg_image` TEXT NOT NULL,
                `btn1_text` VARCHAR(100) DEFAULT 'Explore Collection',
                `btn1_link` VARCHAR(255) DEFAULT '#products-section',
                `btn2_text` VARCHAR(100) DEFAULT 'Buy on Amazon & Flipkart',
                `btn2_link` VARCHAR(255) DEFAULT '#marketplace-section',
                `is_active` TINYINT(1) DEFAULT 1,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            // Seed if table is empty
            $checkHeroCount = $this->pdo->query("SELECT COUNT(*) AS c FROM `hero_slides`")->fetch();
            if (!$checkHeroCount || intval($checkHeroCount['c']) === 0) {
                $this->pdo->exec("INSERT INTO `hero_slides` (`id`, `slide_order`, `badge_text`, `title`, `description`, `bg_image`, `btn1_text`, `btn1_link`, `btn2_text`, `btn2_link`, `is_active`) VALUES
                (1, 1, 'Certified 100% Genuine Designer Fashion', 'RedValley <span class=\"gradient-text\">Signature</span> Festive & Streetwear', 'Upgrade your everyday wardrobe with our trending Kurtis, stylish Western Co-ords & Men\'s Formals. Also order with lightning-fast delivery via Amazon Prime & Flipkart Assured!', 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1800&q=80', 'Explore RedValley Collection', '#products-section', 'Buy on Amazon & Flipkart', '#marketplace-section', 1),
                (2, 2, 'Trending Festive & Everyday Styles at Factory Direct Prices', 'Budget Friendly <span class=\"gradient-text\">Luxury Everyday</span> Looks', 'Pure Cotton Anarkalis, Chikankari sets, and Designer Satin Westerns starting at just ₹499. Verified genuine fabrics.', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1800&q=80', 'Shop Trending Ethnic Wear', '#products-section', 'View Verified Reviews', '#marketplace-section', 1)");
            }
        } catch (Exception $e) {}

        // 6. Ensure site_settings columns for footer, socials & toggles exist
        try {
            $cols = [
                'announcement_active' => "TINYINT(1) DEFAULT 1",
                'coupon_active' => "TINYINT(1) DEFAULT 1",
                'flash_deal_active' => "TINYINT(1) DEFAULT 1",
                'footer_bio' => "TEXT",
                'footer_timing' => "VARCHAR(150) DEFAULT 'Mon - Sat: 9:00 AM - 8:00 PM'",
                'social_instagram' => "VARCHAR(255) DEFAULT 'https://instagram.com'",
                'social_facebook' => "VARCHAR(255) DEFAULT 'https://facebook.com'",
                'social_pinterest' => "VARCHAR(255) DEFAULT 'https://pinterest.com'",
                'social_youtube' => "VARCHAR(255) DEFAULT 'https://youtube.com'",
                'social_twitter' => "VARCHAR(255) DEFAULT 'https://twitter.com'",
                'copyright_text' => "TEXT",
                'catalog_version' => "VARCHAR(50) DEFAULT NULL"
            ];
            foreach ($cols as $colName => $colDef) {
                $chk = $this->pdo->query("SHOW COLUMNS FROM `site_settings` LIKE '$colName'")->fetch();
                if (!$chk) {
                    $this->pdo->exec("ALTER TABLE `site_settings` ADD COLUMN `$colName` $colDef");
                }
            }
        } catch (Exception $e) {}

        // 7. Ensure footer_collections table exists and has items
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS `footer_collections` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `title` VARCHAR(100) NOT NULL,
                `category_slug` VARCHAR(50) DEFAULT 'all',
                `link_url` VARCHAR(255) DEFAULT '#products-section',
                `sort_order` INT DEFAULT 0,
                `is_active` TINYINT(1) DEFAULT 1,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (Exception $e) {}

        // 8. Ensure generated local product/hero images exist in images/ directory
        ensureLocalProductAssets();

        // 9. One-time Catalog Migration to RedValley Men's Track Pants, Lowers & Shorts (10 core products)
        try {
            $verRow = $this->pdo->query("SELECT catalog_version FROM `site_settings` WHERE id = 1 LIMIT 1")->fetch();
            $currentVer = $verRow['catalog_version'] ?? '';
            if ($currentVer !== 'mens_lowers_v1') {
                // Ensure products table exists before seeding
                $this->pdo->exec("CREATE TABLE IF NOT EXISTS `products` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `title` VARCHAR(255) NOT NULL,
                    `brand` VARCHAR(100) DEFAULT 'RedValley',
                    `sku` VARCHAR(60) DEFAULT NULL,
                    `category` VARCHAR(50) NOT NULL,
                    `price` DECIMAL(10,2) NOT NULL,
                    `cost_price` DECIMAL(10,2) DEFAULT 0.00,
                    `mrp` DECIMAL(10,2) NOT NULL,
                    `vendor_id` INT DEFAULT NULL,
                    `rating` DECIMAL(2,1) DEFAULT 4.8,
                    `reviews` INT DEFAULT 1200,
                    `badge` VARCHAR(50) DEFAULT 'bestseller',
                    `badge_text` VARCHAR(100) DEFAULT 'Bestseller',
                    `marketplace` VARCHAR(50) DEFAULT 'both',
                    `marketplace_choice` VARCHAR(100) DEFAULT 'Amazon & Flipkart',
                    `amazon_link` VARCHAR(255) DEFAULT 'https://www.amazon.in',
                    `flipkart_link` VARCHAR(255) DEFAULT 'https://www.flipkart.com',
                    `primary_image` TEXT NOT NULL,
                    `secondary_image` TEXT NOT NULL,
                    `sizes` VARCHAR(255) DEFAULT 'M, L, XL, XXL',
                    `colors` VARCHAR(255) DEFAULT 'Black, Blue',
                    `fabric` TEXT,
                    `weight` VARCHAR(60) DEFAULT NULL,
                    `dimensions` VARCHAR(60) DEFAULT NULL,
                    `description` TEXT,
                    `stock_count` INT DEFAULT 50,
                    `is_active` TINYINT(1) DEFAULT 1,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

                $this->pdo->exec("TRUNCATE TABLE `products`");
                $pStmt = $this->pdo->prepare("INSERT INTO `products`
                    (`id`, `title`, `brand`, `sku`, `category`, `price`, `cost_price`, `mrp`, `rating`, `reviews`, `badge`, `badge_text`, `marketplace`, `marketplace_choice`, `primary_image`, `secondary_image`, `sizes`, `colors`, `fabric`, `weight`, `dimensions`, `description`, `stock_count`, `is_active`)
                    VALUES
                    (:id, :title, 'RedValley', :sku, :category, :price, :cost_price, :mrp, :rating, :reviews, :badge, :badge_text, 'both', :mchoice, :pimg, :simg, :sizes, :colors, :fabric, :weight, :dimensions, :desc, :stock, 1)");

                $mensProducts = [
                    [
                        ':id' => 1, ':title' => 'RedValley Fleece Track Pant', ':sku' => 'RVTPH103F', ':category' => 'track-pants',
                        ':price' => 595.00, ':cost_price' => 360.00, ':mrp' => 1195.00, ':rating' => 4.9, ':reviews' => 1840,
                        ':badge' => 'bestseller', ':badge_text' => '370 GSM Winter Fleece', ':mchoice' => "Amazon's Choice",
                        ':pimg' => 'images/products/rvtph103f.jpg', ':simg' => 'images/products/rvtph103f.jpg',
                        ':sizes' => 'M, L, XL, XXL', ':colors' => 'Black, Blue', ':fabric' => 'P.C Fleece 370 GSM',
                        ':weight' => '550 g', ':dimensions' => '14 x 16 inch',
                        ':desc' => 'Heavyweight 370 GSM P.C brushed fleece men\'s track pant built for winter warmth, gym warmups, and daily comfort. Features an elasticated drawstring waist, deep side pockets, and structured tapered fit.',
                        ':stock' => 60
                    ],
                    [
                        ':id' => 2, ':title' => 'RedValley Taiwan 4 Way Lycra Track Pant', ':sku' => 'RVTPL202', ':category' => 'lycra-lowers',
                        ':price' => 455.00, ':cost_price' => 275.00, ':mrp' => 995.00, ':rating' => 4.8, ':reviews' => 2190,
                        ':badge' => 'amazon', ':badge_text' => '4-Way Stretch', ':mchoice' => 'Amazon Prime Pick',
                        ':pimg' => 'images/products/rvtpl202.jpg', ':simg' => 'images/products/rvtpl202.jpg',
                        ':sizes' => 'M, L, XL, XXL', ':colors' => 'Black, Blue', ':fabric' => 'Taiwan 4 Way Lycra',
                        ':weight' => '400 g', ':dimensions' => '12 x 14 inch',
                        ':desc' => 'Engineered with authentic Taiwan 4-Way Stretch Lycra (400 g) for unrestricted mobility during workouts, running, and activewear travel. Breathable, wrinkle-resistant, and ultra-flexible fit.',
                        ':stock' => 75
                    ],
                    [
                        ':id' => 3, ':title' => 'RedValley Track PC Cotton Pant', ':sku' => 'RVTPH102', ':category' => 'track-pants',
                        ':price' => 395.00, ':cost_price' => 240.00, ':mrp' => 845.00, ':rating' => 4.7, ':reviews' => 2640,
                        ':badge' => 'flipkart', ':badge_text' => 'PC Cotton Hit', ':mchoice' => 'Flipkart Assured',
                        ':pimg' => 'images/products/rvtph102.jpg', ':simg' => 'images/products/rvtph102.jpg',
                        ':sizes' => 'M, L, XL', ':colors' => 'Black, Blue, Light Grey, Dark Grey', ':fabric' => 'P.C Cotton',
                        ':weight' => '300 g', ':dimensions' => '10 x 14 inch',
                        ':desc' => 'All-season 300 g P.C Cotton men\'s lower available in 4 classic everyday shades. Soft skin-friendly cotton-poly knit ideal for daily lounging, morning walks, and casual outings.',
                        ':stock' => 80
                    ],
                    [
                        ':id' => 4, ':title' => 'RedValley Lycra Track Pant', ':sku' => 'RVTPL101', ':category' => 'lycra-lowers',
                        ':price' => 315.00, ':cost_price' => 190.00, ':mrp' => 645.00, ':rating' => 4.7, ':reviews' => 3410,
                        ':badge' => 'hot', ':badge_text' => '5 Color Variants', ':mchoice' => 'Flipkart Bestseller',
                        ':pimg' => 'images/products/rvtpl101.jpg', ':simg' => 'images/products/rvtpl101.jpg',
                        ':sizes' => 'M, L, XL, XXL', ':colors' => 'Black, Blue, Light Grey, Royal Blue, Bottle Green', ':fabric' => '2 Way Lycra',
                        ':weight' => '250 g', ':dimensions' => '10 x 14 inch',
                        ':desc' => 'Lightweight 2-Way Lycra men\'s sports lower available in 5 vibrant shades (Black, Blue, Light Grey, Royal Blue, Bottle Green). Smooth athletic finish with deep pockets and stretch comfort.',
                        ':stock' => 95
                    ],
                    [
                        ':id' => 5, ':title' => 'RedValley N.S Lycra Track Pant', ':sku' => 'RVTPN301', ':category' => 'lycra-lowers',
                        ':price' => 295.00, ':cost_price' => 180.00, ':mrp' => 695.00, ':rating' => 4.8, ':reviews' => 1980,
                        ':badge' => 'bestseller', ':badge_text' => 'Quick-Dry NS', ':mchoice' => 'Amazon & Flipkart Hit',
                        ':pimg' => 'images/products/rvtpn301.jpg', ':simg' => 'images/products/rvtpn301.jpg',
                        ':sizes' => 'M, L, XL, XXL', ':colors' => 'Black, Blue, Dark Grey', ':fabric' => 'N.S Taiwan',
                        ':weight' => '200 g', ':dimensions' => '10 x 14 inch',
                        ':desc' => 'Featherlight 200 g N.S Taiwan activewear track pant designed for running, cricket, and gym sessions. Fast-drying breathable weave with sleek sporty drape.',
                        ':stock' => 85
                    ],
                    [
                        ':id' => 6, ':title' => 'RedValley Track Pant', ':sku' => 'RVTPH101', ':category' => 'track-pants',
                        ':price' => 365.00, ':cost_price' => 220.00, ':mrp' => 995.00, ':rating' => 4.6, ':reviews' => 1540,
                        ':badge' => 'flipkart', ':badge_text' => 'Spun Sinker Fit', ':mchoice' => 'Flipkart Assured',
                        ':pimg' => 'images/products/rvtph101.jpg', ':simg' => 'images/products/rvtph101.jpg',
                        ':sizes' => 'M, L, XL', ':colors' => 'Black, Blue, Light Grey', ':fabric' => 'Spun Sinker',
                        ':weight' => '250 g', ':dimensions' => '10 x 14 inch',
                        ':desc' => 'Classic Spun Sinker knit men\'s lower (250 g) with soft brushed interior feel, anti-pilling finish, and durable dual stitching for everyday comfort.',
                        ':stock' => 70
                    ],
                    [
                        ':id' => 7, ':title' => 'RedValley N.S Shorts Sports Wear for Men', ':sku' => 'RVSN302', ':category' => 'shorts',
                        ':price' => 275.00, ':cost_price' => 165.00, ':mrp' => 745.00, ':rating' => 4.8, ':reviews' => 2870,
                        ':badge' => 'amazon', ':badge_text' => 'Sports & Gym', ':mchoice' => "Amazon's Choice",
                        ':pimg' => 'images/products/rvsn302.jpg', ':simg' => 'images/products/rvsn302.jpg',
                        ':sizes' => 'M, L, XL', ':colors' => 'Black, Blue, Light Grey', ':fabric' => 'N.S Taiwan',
                        ':weight' => '150 g', ':dimensions' => '6 x 8 inch',
                        ':desc' => 'Ultra-light 150 g N.S Taiwan men\'s athletic shorts built for high-intensity workouts, running, and summer sports. Quick-dry sweat-wicking fabric with elastic drawstring waist.',
                        ':stock' => 110
                    ],
                    [
                        ':id' => 8, ':title' => 'RedValley P.C Double Strip Shorts for Men', ':sku' => 'RVSH104', ':category' => 'shorts',
                        ':price' => 275.00, ':cost_price' => 165.00, ':mrp' => 745.00, ':rating' => 4.7, ':reviews' => 2210,
                        ':badge' => 'hot', ':badge_text' => 'Double Strip Hit', ':mchoice' => 'Flipkart Bestseller',
                        ':pimg' => 'images/products/rvsh104.jpg', ':simg' => 'images/products/rvsh104.jpg',
                        ':sizes' => 'M, L, XL, XXL', ':colors' => 'Black, Blue', ':fabric' => 'Spun Sinker',
                        ':weight' => '200 g', ':dimensions' => '6 x 8 inch',
                        ':desc' => 'Sporty double-stripe side-taped men\'s shorts crafted in 200 g Spun Sinker knit. Stylish above-knee fit ideal for casual wear, evening walks, and gym routines.',
                        ':stock' => 100
                    ],
                    [
                        ':id' => 9, ':title' => 'RedValley Print Shorts for Men', ':sku' => 'RVSN303', ':category' => 'shorts',
                        ':price' => 325.00, ':cost_price' => 195.00, ':mrp' => 655.00, ':rating' => 4.7, ':reviews' => 1360,
                        ':badge' => 'flipkart', ':badge_text' => 'Printed Summer Edit', ':mchoice' => 'Flipkart Trend',
                        ':pimg' => 'images/products/rvsn303.jpg', ':simg' => 'images/products/rvsn303.jpg',
                        ':sizes' => 'M, L, XL', ':colors' => 'Blue Print, Light Blue Print', ':fabric' => 'P.C',
                        ':weight' => '150 g', ':dimensions' => '6 x 8 inch',
                        ':desc' => 'Fresh summer-ready 150 g P.C printed shorts for men in Blue Print and Light Blue Print designs. Breathable comfort fit for home lounging, vacations, and casual outings.',
                        ':stock' => 65
                    ],
                    [
                        ':id' => 10, ':title' => 'RedValley Cotton Cargo Track Pant for Men', ':sku' => 'RVTPC404', ':category' => 'cargo',
                        ':price' => 415.00, ':cost_price' => 250.00, ':mrp' => 995.00, ':rating' => 4.9, ':reviews' => 2940,
                        ':badge' => 'bestseller', ':badge_text' => 'Multi-Pocket Cargo', ':mchoice' => "Amazon's Choice",
                        ':pimg' => 'images/products/rvtpc404.jpg', ':simg' => 'images/products/rvtpc404.jpg',
                        ':sizes' => 'M, L, XL, XXL', ':colors' => 'Black, Blue, Green', ':fabric' => 'P.C Cargo',
                        ':weight' => '350 g', ':dimensions' => '10 x 14 inch',
                        ':desc' => 'Rugged yet super-comfortable 350 g P.C Cargo men\'s track pant with spacious utility flap pockets, drawstring elastic waist, and modern streetwear silhouette.',
                        ':stock' => 70
                    ]
                ];

                foreach ($mensProducts as $mp) {
                    $pStmt->execute($mp);
                }

                // Update Categories for Men's Track Pants & Shorts
                $this->pdo->exec("TRUNCATE TABLE `categories`");
                $this->pdo->exec("INSERT INTO `categories` (`name`, `slug`, `offer_text`, `image_url`, `badge_pill`, `sort_order`, `is_active`) VALUES
                ('Fleece & Cotton Lowers', 'track-pants', 'Starting ₹365', 'images/products/rvtph103f.jpg', '370 GSM & PC', 1, 1),
                ('Lycra & Gym Tracks', 'lycra-lowers', '4-Way & 2-Way', 'images/products/rvtpl202.jpg', 'Sports Fit', 2, 1),
                ('Cargo Track Pants', 'cargo', 'Multi-Pocket Fit', 'images/products/rvtpc404.jpg', 'P.C Cargo', 3, 1),
                ('Men\'s Sports Shorts', 'shorts', 'Starting ₹275', 'images/products/rvsh104.jpg', 'Shorts & NS', 4, 1),
                ('Budget Under ₹350', 'flash', 'Factory Direct', 'images/products/rvtpn301.jpg', 'Best Value', 5, 1),
                ('Top Bestsellers', 'bestseller', 'Rated 4.8★+', 'images/products/rvtpl101.jpg', 'Hot Drops', 6, 1)");

                // Update Hero Slides for Men's Track Pants & Shorts
                $this->pdo->exec("TRUNCATE TABLE `hero_slides`");
                $this->pdo->exec("INSERT INTO `hero_slides` (`id`, `slide_order`, `badge_text`, `title`, `description`, `bg_image`, `btn1_text`, `btn1_link`, `btn2_text`, `btn2_link`, `is_active`) VALUES
                (1, 1, 'Men\'s Track Pants, Lowers & Sportswear Specialists', 'RedValley <span class=\"gradient-text\">Men\'s Lowers</span> & Track Pants', '370 GSM P.C Fleece, Taiwan 4-Way Stretch Lycra, Cotton Cargo Track Pants & Sports Shorts starting at ₹275. Multiple colour variants & sizes M to XXL ready to ship!', 'images/hero/hero_mens_joggers.jpg', 'Explore All 10 Styles', '#products-section', 'Buy on Amazon & Flipkart', '#marketplace-section', 1),
                (2, 2, 'Factory Direct Pricing • Multiple Colour Variants Ready', 'Built For <span class=\"gradient-text\">Gym, Sports & Daily</span> Comfort', 'Taiwan 4-Way Lycra, N.S Quick-Dry Shorts & Double-Strip Knit Lowers crafted for rugged durability & stretch comfort. Order retail or wholesale directly!', 'images/products/rvtpl202.jpg', 'Shop Lycra & Shorts', '#products-section', 'View Store Assurances', '#marketplace-section', 1)");

                // Update Footer Collections
                $this->pdo->exec("TRUNCATE TABLE `footer_collections`");
                $this->pdo->exec("INSERT INTO `footer_collections` (`id`, `title`, `category_slug`, `link_url`, `sort_order`, `is_active`) VALUES
                (1, '370 GSM Fleece Track Pants', 'track-pants', '#products-section', 1, 1),
                (2, 'Taiwan 4-Way Lycra Lowers', 'lycra-lowers', '#products-section', 2, 1),
                (3, 'P.C Cotton Cargo Lowers', 'cargo', '#products-section', 3, 1),
                (4, 'N.S Sports & Double-Strip Shorts', 'shorts', '#products-section', 4, 1),
                (5, 'Printed Men\'s Summer Shorts', 'shorts', '#products-section', 5, 1),
                (6, 'Factory Deals Under ₹350', 'flash', '#products-section', 6, 1)");

                // Update Site Settings copy to Menswear Track Pants & Lowers (keeping contact info & logo intact)
                $this->pdo->exec("UPDATE `site_settings` SET
                    `tagline` = 'MEN\'S LOWERS & SPORTSWEAR',
                    `announcement_badge` = 'MEN\'S FACTORY DIRECT',
                    `announcement_text` = 'Premium Men\'s Track Pants, 4-Way Lycra Lowers, Cargos & Sports Shorts starting at ₹275 • Retail & Wholesale Orders!',
                    `hero_title` = 'RedValley <span class=\"gradient-text\">Men\'s Lowers</span> & Track Pants',
                    `hero_desc` = '370 GSM Fleece, Taiwan 4-Way Lycra, P.C Cotton Lowers, Cargos & Sports Shorts in multiple colours & sizes (M to XXL).',
                    `footer_bio` = 'RedValley Fashion specializes in premium men\'s track pants, fleece joggers, 4-way Lycra lowers, cargo pants, and athletic shorts crafted at factory-direct prices in India.',
                    `catalog_version` = 'mens_lowers_v1'
                WHERE id = 1");
            }
        } catch (Exception $e) {}
    }
}

// Helper to ensure generated local product & hero assets exist inside images/
function ensureLocalProductAssets() {
    $rootDir = realpath(__DIR__ . '/..');
    if (!$rootDir) return;

    $artifactDir = 'C:/Users/Asus/.gemini/antigravity/brain/0ecd5b0d-6aca-4d05-9cf1-9fce922e6a44';
    $assetMap = [
        'images/products/rvtph103f.jpg' => $artifactDir . '/rvtph103f_1796375709459.jpg',
        'images/products/rvtpl202.jpg'  => $artifactDir . '/rvtpl202_1796375710496.jpg',
        'images/products/rvtph102.jpg'  => $artifactDir . '/rvtph102_v2_1796375732034.jpg',
        'images/products/rvtpl101.jpg'  => $artifactDir . '/rvtpl101_1796375716190.jpg',
        'images/products/rvtpn301.jpg'  => $artifactDir . '/rvtpn301_1796375723788.jpg',
        'images/products/rvtph101.jpg'  => $artifactDir . '/rvtph101_1796375726164.jpg',
        'images/products/rvsn302.jpg'   => $artifactDir . '/rvsn302_v2_1796375761200.jpg',
        'images/products/rvsh104.jpg'   => $artifactDir . '/rvsh104_1796375738391.jpg',
        'images/products/rvsn303.jpg'   => $artifactDir . '/rvsn303_1796375742775.jpg',
        'images/products/rvtpc404.jpg'  => $artifactDir . '/mens_cargo_track_pant_jogger_1796375798628.jpg',
        'images/hero/hero_mens_joggers.jpg' => $artifactDir . '/hero_joggers_banner_1796375800705.jpg',
    ];

    foreach ($assetMap as $relDest => $srcPath) {
        $fullDest = $rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relDest);
        if (!file_exists($fullDest) && file_exists($srcPath)) {
            $dir = dirname($fullDest);
            if (!is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }
            @copy($srcPath, $fullDest);
        }
    }
}

// Global helper function to get PDO instance
function getDB() {
    return Database::getInstance();
}
