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

        // 4. Ensure cost_price & vendor_id columns exist on products table
        try {
            $colCheck = $this->pdo->query("SHOW COLUMNS FROM `products` LIKE 'cost_price'")->fetch();
            if (!$colCheck) {
                $this->pdo->exec("ALTER TABLE `products` ADD COLUMN `cost_price` DECIMAL(10,2) DEFAULT 0.00 AFTER `price`, ADD COLUMN `vendor_id` INT DEFAULT NULL AFTER `cost_price`");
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
                'copyright_text' => "TEXT"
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

            $checkFootCount = $this->pdo->query("SELECT COUNT(*) AS c FROM `footer_collections`")->fetch();
            if (!$checkFootCount || intval($checkFootCount['c']) === 0) {
                $this->pdo->exec("INSERT INTO `footer_collections` (`id`, `title`, `category_slug`, `link_url`, `sort_order`, `is_active`) VALUES
                (1, 'Kurtis & Suit Sets', 'ethnic', '#products-section', 1, 1),
                (2, 'Western Maxi Dresses', 'western', '#products-section', 2, 1),
                (3, 'Satin Co-ord Sets', 'coord', '#products-section', 3, 1),
                (4, 'Men\'s Casual Shirts', 'men', '#products-section', 4, 1),
                (5, 'Designer Georgette Sarees', 'saree', '#products-section', 5, 1),
                (6, 'Flash Deals Under ₹699', 'flash', '#products-section', 6, 1)");
            }
        } catch (Exception $e) {}
    }
}

// Global helper function to get PDO instance
function getDB() {
    return Database::getInstance();
}
