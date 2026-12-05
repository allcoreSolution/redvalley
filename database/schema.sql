-- ==============================================================================
-- REDVALLEY FASHION - DATABASE SCHEMA & SEED DATA
-- Database: redvalley_fashion_db
-- Complete Retail & Wholesale Store Management (Vendors, Customers, Sales, Purchases, Ledger)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `redvalley_fashion_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `redvalley_fashion_db`;

-- 1. ADMIN USERS TABLE
CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `role` VARCHAR(50) DEFAULT 'Super Admin',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. VENDORS / SUPPLIERS TABLE
CREATE TABLE IF NOT EXISTS `vendors` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. CUSTOMERS TABLE
CREATE TABLE IF NOT EXISTS `customers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(20) NOT NULL UNIQUE,
    `email` VARCHAR(100) DEFAULT NULL,
    `city` VARCHAR(100) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `total_orders` INT DEFAULT 0,
    `total_spent` DECIMAL(12,2) DEFAULT 0.00,
    `balance_due` DECIMAL(12,2) DEFAULT 0.00,
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. PRODUCTS & INVENTORY TABLE
CREATE TABLE IF NOT EXISTS `products` (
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
    `back_image` TEXT DEFAULT NULL,
    `catalog_image` TEXT DEFAULT NULL,
    `gallery_images` TEXT DEFAULT NULL,
    `sizes` VARCHAR(255) DEFAULT 'M, L, XL, XXL',
    `colors` VARCHAR(255) DEFAULT 'Black, Blue',
    `fabric` TEXT,
    `weight` VARCHAR(60) DEFAULT NULL,
    `dimensions` VARCHAR(60) DEFAULT NULL,
    `description` TEXT,
    `stock_count` INT DEFAULT 50,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. ENQUIRIES & SALES ORDERS TABLE (Order Now Leads & Orders)
CREATE TABLE IF NOT EXISTS `enquiries` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. PURCHASES TABLE (Stock Inward & Vendor Bills)
CREATE TABLE IF NOT EXISTS `purchases` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. LEDGER / KHATA BOOK TABLE (Customer & Vendor Ledger)
CREATE TABLE IF NOT EXISTS `ledger_entries` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. LEGACY ORDERS TABLE (Maintained for backward compatibility)
CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_number` VARCHAR(50) NOT NULL UNIQUE,
    `customer_name` VARCHAR(150) NOT NULL,
    `customer_email` VARCHAR(150) DEFAULT NULL,
    `customer_phone` VARCHAR(20) NOT NULL,
    `delivery_address` TEXT NOT NULL,
    `pincode` VARCHAR(10) NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `state` VARCHAR(100) NOT NULL,
    `latitude` DECIMAL(10,8) DEFAULT NULL,
    `longitude` DECIMAL(11,8) DEFAULT NULL,
    `maps_url` TEXT DEFAULT NULL,
    `subtotal` DECIMAL(10,2) NOT NULL,
    `discount_amount` DECIMAL(10,2) DEFAULT 0.00,
    `coupon_code` VARCHAR(50) DEFAULT NULL,
    `total_amount` DECIMAL(10,2) NOT NULL,
    `payment_method` VARCHAR(50) DEFAULT 'COD',
    `order_status` VARCHAR(50) DEFAULT 'Pending',
    `tracking_number` VARCHAR(100) DEFAULT NULL,
    `courier_partner` VARCHAR(100) DEFAULT 'BlueDart Express',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==============================================================================
-- SEED DATA
-- ==============================================================================

-- 1. Default Admin Credentials (Username: admin | Password: admin123)
INSERT INTO `admin_users` (`id`, `username`, `password_hash`, `name`, `email`, `role`)
VALUES (1, 'admin', '$2y$10$tJ9F0xU.Fp1Y/F26mX7VfexQjM0b1mG3eW1Q2FhK9s3yG0T.w66gG', 'Store Administrator', 'kpyadav755@gmail.com', 'Super Admin')
ON DUPLICATE KEY UPDATE `username`=`username`;

-- 2. Initial Vendors / Suppliers
INSERT INTO `vendors` (`id`, `name`, `company_name`, `phone`, `email`, `city`, `address`, `gstin`, `total_purchases`, `balance_due`, `notes`) VALUES
(1, 'Rajesh Agarwal', 'Surat Shahi Silk Mills', '9825123456', 'rajesh@suratsilk.in', 'Surat, Gujarat', 'Ring Road Textile Market, Surat', '24AABCS1429B1Z8', 125000.00, 15000.00, 'Primary supplier for Banarasi & Georgette festive sarees.'),
(2, 'Vikas Meena', 'Jaipur Cotton Print Crafts', '9414098765', 'vikas@jaipurprint.com', 'Jaipur, Rajasthan', 'Sanganer Industrial Area, Jaipur', '08AACVJ9912F1Z4', 85000.00, 0.00, 'Pure cotton Anarkali & Straight Kurtis manufacturer.'),
(3, 'Tariq Hussain', 'Lucknowi Zardozi & Chikankari', '9450112233', 'tariq@lucknowchikan.in', 'Lucknow, UP', 'Chowk Mandi, Old Lucknow', '09AAKPL4481M1Z1', 95000.00, 8000.00, 'Authentic hand-embroidered mulmul Chikankari tops & sets.'),
(4, 'Sanjay Patel', 'Korean Satin & Fabrics Hub', '9898234567', 'sanjay@satinhub.com', 'Ahmedabad, Gujarat', 'New Cloth Market, Ahmedabad', '24AAFPS8821K1ZZ', 65000.00, 0.00, 'Luxury satin co-ord fabrics & western materials.')
ON DUPLICATE KEY UPDATE `name`=`name`;

-- 3. Initial Customers
INSERT INTO `customers` (`id`, `name`, `phone`, `email`, `city`, `address`, `total_orders`, `total_spent`, `balance_due`, `notes`) VALUES
(1, 'Priya Sharma', '9811223344', 'priya.sharma@gmail.com', 'Noida', 'Flat 402, Lotus Boulevards, Sector 100, Noida', 3, 4290.00, 0.00, 'Frequent buyer of Anarkali sets. Prefers M size.'),
(2, 'Rahul Verma', '9876543210', 'rahul.verma@outlook.com', 'New Delhi', 'B-12, Green Park Extension, New Delhi', 2, 2198.00, 0.00, 'Likes Linen Mandarin Shirts (Size 40).'),
(3, 'Ananya Deshmukh', '9820112233', 'ananya.d@gmail.com', 'Mumbai', '104 Sea Pearl, Bandra West, Mumbai', 1, 999.00, 0.00, 'Enquired via Instagram, ordered Rose Dust Satin Co-ord.'),
(4, 'Kavita Nair', '9845012345', 'kavita.nair@yahoo.com', 'Bengaluru', 'Villa 24, Prestige Palms, Whitefield, Bengaluru', 2, 2398.00, 500.00, 'Local boutique reseller, regular orders.'),
(5, 'Amit Singhania', '9414012345', 'amit.singhania@gmail.com', 'Jaipur', 'Plot 55, Malviya Nagar, Jaipur', 1, 649.00, 0.00, 'WhatsApp direct buyer.')
ON DUPLICATE KEY UPDATE `name`=`name`;

-- 4. Core Store Products (Men's Track Pants, Lowers & Sports Shorts)
INSERT INTO `products` (`id`, `title`, `brand`, `sku`, `category`, `price`, `cost_price`, `mrp`, `rating`, `reviews`, `badge`, `badge_text`, `primary_image`, `secondary_image`, `sizes`, `colors`, `fabric`, `weight`, `dimensions`, `description`, `stock_count`) VALUES
(1, 'RedValley Fleece Track Pant', 'RedValley', 'RVTPH103F', 'track-pants', 595.00, 360.00, 1195.00, 4.9, 1840, 'bestseller', '370 GSM Winter Fleece', 'images/products/rvtph103f.jpg', 'images/products/rvtph103f.jpg', 'M, L, XL, XXL', 'Black, Blue', 'P.C Fleece 370 GSM', '550 g', '14 x 16 inch', 'Heavyweight 370 GSM P.C brushed fleece men\'s track pant built for winter warmth, gym warmups, and daily comfort.', 60),
(2, 'RedValley Taiwan 4 Way Lycra Track Pant', 'RedValley', 'RVTPL202', 'lycra-lowers', 455.00, 275.00, 995.00, 4.8, 2190, 'amazon', '4-Way Stretch', 'images/products/rvtpl202.jpg', 'images/products/rvtpl202.jpg', 'M, L, XL, XXL', 'Black, Blue', 'Taiwan 4 Way Lycra', '400 g', '12 x 14 inch', 'Engineered with authentic Taiwan 4-Way Stretch Lycra for unrestricted mobility during workouts, running, and activewear travel.', 75),
(3, 'RedValley Track PC Cotton Pant', 'RedValley', 'RVTPH102', 'track-pants', 395.00, 240.00, 845.00, 4.7, 2640, 'flipkart', 'PC Cotton Hit', 'images/products/rvtph102.jpg', 'images/products/rvtph102.jpg', 'M, L, XL', 'Black, Blue, Light Grey, Dark Grey', 'P.C Cotton', '300 g', '10 x 14 inch', 'All-season 300 g P.C Cotton men\'s lower available in 4 classic everyday shades.', 80),
(4, 'RedValley Lycra Track Pant', 'RedValley', 'RVTPL101', 'lycra-lowers', 315.00, 190.00, 645.00, 4.7, 3410, 'hot', '5 Color Variants', 'images/products/rvtpl101.jpg', 'images/products/rvtpl101.jpg', 'M, L, XL, XXL', 'Black, Blue, Light Grey, Royal Blue, Bottle Green', '2 Way Lycra', '250 g', '10 x 14 inch', 'Lightweight 2-Way Lycra men\'s sports lower available in 5 vibrant shades with deep pockets and stretch comfort.', 95),
(5, 'RedValley N.S Lycra Track Pant', 'RedValley', 'RVTPN301', 'lycra-lowers', 295.00, 180.00, 695.00, 4.8, 1980, 'bestseller', 'Quick-Dry NS', 'images/products/rvtpn301.jpg', 'images/products/rvtpn301.jpg', 'M, L, XL, XXL', 'Black, Blue, Dark Grey', 'N.S Taiwan', '200 g', '10 x 14 inch', 'Featherlight 200 g N.S Taiwan activewear track pant designed for running, cricket, and gym sessions.', 85),
(6, 'RedValley Track Pant', 'RedValley', 'RVTPH101', 'track-pants', 365.00, 220.00, 995.00, 4.6, 1540, 'flipkart', 'Spun Sinker Fit', 'images/products/rvtph101.jpg', 'images/products/rvtph101.jpg', 'M, L, XL', 'Black, Blue, Light Grey', 'Spun Sinker', '250 g', '10 x 14 inch', 'Classic Spun Sinker knit men\'s lower with soft interior feel and durable stitching.', 70),
(7, 'RedValley N.S Shorts Sports Wear for Men', 'RedValley', 'RVSN302', 'shorts', 275.00, 165.00, 745.00, 4.8, 2870, 'amazon', 'Sports & Gym', 'images/products/rvsn302.jpg', 'images/products/rvsn302.jpg', 'M, L, XL', 'Black, Blue, Light Grey', 'N.S Taiwan', '150 g', '6 x 8 inch', 'Ultra-light 150 g N.S Taiwan men\'s athletic shorts built for high-intensity workouts and summer sports.', 110),
(8, 'RedValley P.C Double Strip Shorts for Men', 'RedValley', 'RVSH104', 'shorts', 275.00, 165.00, 745.00, 4.7, 2210, 'hot', 'Double Strip Hit', 'images/products/rvsh104.jpg', 'images/products/rvsh104.jpg', 'M, L, XL, XXL', 'Black, Blue', 'Spun Sinker', '200 g', '6 x 8 inch', 'Sporty double-stripe side-taped men\'s shorts crafted in 200 g Spun Sinker knit.', 100),
(9, 'RedValley Print Shorts for Men', 'RedValley', 'RVSN303', 'shorts', 325.00, 195.00, 655.00, 4.7, 1360, 'flipkart', 'Printed Summer Edit', 'images/products/rvsn303.jpg', 'images/products/rvsn303.jpg', 'M, L, XL', 'Blue Print, Light Blue Print', 'P.C', '150 g', '6 x 8 inch', 'Fresh summer-ready 150 g P.C printed shorts for men in Blue Print and Light Blue Print designs.', 65),
(10, 'RedValley Cotton Cargo Track Pant for Men', 'RedValley', 'RVTPC404', 'cargo', 415.00, 250.00, 995.00, 4.9, 2940, 'bestseller', 'Multi-Pocket Cargo', 'images/products/rvtpc404.jpg', 'images/products/rvtpc404.jpg', 'M, L, XL, XXL', 'Black, Blue, Green', 'P.C Cargo', '350 g', '10 x 14 inch', 'Rugged yet super-comfortable 350 g P.C Cargo men\'s track pant with spacious utility flap pockets.', 70)
ON DUPLICATE KEY UPDATE `title`=`title`;

-- 5. Initial Enquiries & Orders
INSERT INTO `enquiries` (`id`, `enquiry_number`, `customer_name`, `customer_phone`, `city`, `delivery_address`, `product_id`, `product_name`, `product_image`, `selected_size`, `quantity`, `unit_price`, `total_amount`, `contact_preference`, `source`, `status`, `payment_status`, `admin_notes`) VALUES
(1, 'ENQ-2026-101', 'Priya Sharma', '9811223344', 'Noida', 'Flat 402, Lotus Boulevards, Sector 100, Noida', 1, 'Maroon Embroidered Anarkali Kurti & Pant Set with Dupatta', 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=700&q=80', 'M', 1, 899.00, 899.00, 'WhatsApp', 'Website Enquiry', 'New Enquiry', 'Unpaid', 'Customer asked for delivery before Friday festive pooja.'),
(2, 'ENQ-2026-102', 'Sunita Kushwaha', '9935112233', 'Lucknow', 'Gomti Nagar, Near Manoj Pandey Chauraha, Lucknow', 6, 'Lucknowi Handcrafted Chikankari Straight Cotton Kurti', 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=700&q=80', 'L', 2, 499.00, 998.00, 'Phone Call', 'Website Enquiry', 'Contacted', 'Unpaid', 'Called customer, confirmed Pink and White color option.'),
(3, 'ENQ-2026-103', 'Rahul Verma', '9876543210', 'New Delhi', 'B-12, Green Park Extension, New Delhi', 4, 'Men\'s Classic Slim-Fit Mandarin Collar Pure Linen Shirt', 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=700&q=80', '40 (L)', 1, 649.00, 649.00, 'WhatsApp', 'WhatsApp Order', 'Order Confirmed', 'Paid', 'Order confirmed on WhatsApp, paid via UPI.'),
(4, 'ENQ-2026-104', 'Ananya Deshmukh', '9820112233', 'Mumbai', '104 Sea Pearl, Bandra West, Mumbai', 3, 'Chic Rose Dust Satin 2-Piece Notch Collar Co-ord Set', 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=700&q=80', 'S', 1, 999.00, 999.00, 'Phone Call', 'Website Enquiry', 'Dispatched', 'Unpaid', 'Dispatched via BlueDart AWB #BD88921.'),
(5, 'ENQ-2026-105', 'Vikram Rathore', '9845012345', 'Indore', 'Vijay Nagar, Scheme 54, Indore', 7, 'Men\'s Royal Festive Jacquard Nehru Jacket & Kurta Set', 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=700&q=80', '42', 1, 1249.00, 1249.00, 'WhatsApp', 'Website Enquiry', 'Delivered', 'Paid', 'Delivered successfully and customer gave 5-star review.')
ON DUPLICATE KEY UPDATE `enquiry_number`=`enquiry_number`;

-- 6. Initial Purchases (Vendor Bills)
INSERT INTO `purchases` (`id`, `invoice_no`, `vendor_id`, `vendor_name`, `total_amount`, `paid_amount`, `balance_due`, `payment_status`, `purchase_date`, `items_summary`, `notes`) VALUES
(1, 'PUR-2026-001', 1, 'Surat Shahi Silk Mills', 45000.00, 30000.00, 15000.00, 'Partial', '2026-11-10', '50 Pcs Festive Georgette Sarees & Banarasi Silk Sets', 'Advance paid 30k via RTGS, balance 15k due in 30 days.'),
(2, 'PUR-2026-002', 2, 'Jaipur Cotton Print Crafts', 32000.00, 32000.00, 0.00, 'Paid', '2026-11-15', '75 Pcs Pure Cotton Anarkali Sets & Dupatta', 'Full payment settled upon stock arrival.'),
(3, 'PUR-2026-003', 3, 'Lucknowi Zardozi & Chikankari', 28000.00, 20000.00, 8000.00, 'Partial', '2026-11-20', '120 Pcs Handcrafted Mulmul Chikankari Kurtis', 'Stock received at Lucknow warehouse. Balance 8k due next week.')
ON DUPLICATE KEY UPDATE `invoice_no`=`invoice_no`;

-- 7. Initial Ledger Entries (Khata Book)
INSERT INTO `ledger_entries` (`id`, `party_type`, `party_id`, `party_name`, `party_phone`, `entry_type`, `debit`, `credit`, `balance`, `reference_no`, `description`, `entry_date`) VALUES
(1, 'vendor', 1, 'Surat Shahi Silk Mills', '9825123456', 'Purchase', 0.00, 45000.00, 45000.00, 'PUR-2026-001', 'Purchase Invoice #PUR-2026-001 (50 pcs Sarees)', '2026-11-10'),
(2, 'vendor', 1, 'Surat Shahi Silk Mills', '9825123456', 'Payment Paid', 30000.00, 0.00, 15000.00, 'TXN-RTGS-9821', 'Part payment made via RTGS to vendor account', '2026-11-11'),
(3, 'vendor', 2, 'Jaipur Cotton Print Crafts', '9414098765', 'Purchase', 0.00, 32000.00, 32000.00, 'PUR-2026-002', 'Purchase Invoice #PUR-2026-002 (Cotton Anarkalis)', '2026-11-15'),
(4, 'vendor', 2, 'Jaipur Cotton Print Crafts', '9414098765', 'Payment Paid', 32000.00, 0.00, 0.00, 'TXN-UPI-4412', 'Full payment settled via NetBanking', '2026-11-15'),
(5, 'vendor', 3, 'Lucknowi Zardozi & Chikankari', '9450112233', 'Purchase', 0.00, 28000.00, 28000.00, 'PUR-2026-003', 'Chikankari Kurtis batch 120 pcs', '2026-11-20'),
(6, 'vendor', 3, 'Lucknowi Zardozi & Chikankari', '9450112233', 'Payment Paid', 20000.00, 0.00, 8000.00, 'TXN-CASH-002', 'Cash advance paid at workshop', '2026-11-20'),
(7, 'customer', 1, 'Priya Sharma', '9811223344', 'Sale', 899.00, 0.00, 899.00, 'ENQ-2026-101', 'Anarkali Set order booked', '2026-11-24'),
(8, 'customer', 4, 'Kavita Nair', '9845012345', 'Sale', 2398.00, 0.00, 2398.00, 'ORD-BLR-02', '2 Pcs Silk Sarees delivered', '2026-11-22'),
(9, 'customer', 4, 'Kavita Nair', '9845012345', 'Payment Received', 0.00, 1898.00, 500.00, 'UPI-REC-901', 'Received partial payment via GPay, 500 balance remaining', '2026-11-23')
ON DUPLICATE KEY UPDATE `id`=`id`;

-- 8. WEBSITE MANAGEMENT & SETTINGS TABLE
CREATE TABLE IF NOT EXISTS `site_settings` (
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
    `announcement_active` TINYINT(1) DEFAULT 1,
    `coupon_active` TINYINT(1) DEFAULT 1,
    `flash_deal_active` TINYINT(1) DEFAULT 1,
    `footer_bio` TEXT DEFAULT 'RedValley Fashion brings you modern, trendsetting ethnic and contemporary fashion. Built with love in India, crafted for the global Indian.',
    `footer_timing` VARCHAR(150) DEFAULT 'Mon - Sat: 9:00 AM - 8:00 PM',
    `social_instagram` VARCHAR(255) DEFAULT 'https://instagram.com',
    `social_facebook` VARCHAR(255) DEFAULT 'https://facebook.com',
    `social_pinterest` VARCHAR(255) DEFAULT 'https://pinterest.com',
    `social_youtube` VARCHAR(255) DEFAULT 'https://youtube.com',
    `social_twitter` VARCHAR(255) DEFAULT 'https://twitter.com',
    `copyright_text` TEXT DEFAULT '© 2026 RedValley Fashion. All Rights Reserved. Products proudly listed on RedValleyFashion.com, Amazon.in & Flipkart.com.',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `site_settings` (`id`, `store_name`, `tagline`, `logo_url`, `phone`, `whatsapp_number`, `email`, `address`, `announcement_badge`, `announcement_text`, `primary_coupon`, `coupon_discount_text`, `hero_title`, `hero_desc`, `announcement_active`, `coupon_active`, `flash_deal_active`, `footer_timing`, `social_instagram`, `social_facebook`, `social_pinterest`, `social_youtube`, `social_twitter`)
VALUES (1, 'RedValley', 'FASHION • INDIA', 'redvalley_logo.png', '9935904494', '9935904494', 'kpyadav755@gmail.com', 'Plot no 14, shagun vihar colony near Amrai gaon, takrohi bazar, indra nagar lucknow 226028', 'FESTIVE MEGA SALE', 'Flat 40% OFF Festive Drops • Also on Amazon Prime & Flipkart Assured with 1-Day Delivery!', 'REDVALLEY20', 'Flat 20% OFF', 'RedValley Signature Festive & Streetwear', 'Upgrade your everyday wardrobe with our trending Kurtis, stylish Western Co-ords & Men\'s Formals.', 1, 1, 1, 'Mon - Sat: 9:00 AM - 8:00 PM', 'https://instagram.com', 'https://facebook.com', 'https://pinterest.com', 'https://youtube.com', 'https://twitter.com');

-- 9. PRODUCT CATEGORIES TABLE
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `offer_text` VARCHAR(100) DEFAULT 'Special Offer',
    `image_url` TEXT NOT NULL,
    `badge_pill` VARCHAR(100) DEFAULT NULL,
    `sort_order` INT DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `categories` (`name`, `slug`, `offer_text`, `image_url`, `badge_pill`, `sort_order`, `is_active`) VALUES
('Fleece & Cotton Lowers', 'track-pants', 'Starting ₹365', 'images/products/rvtph103f.jpg', '370 GSM & PC', 1, 1),
('Lycra & Gym Tracks', 'lycra-lowers', '4-Way & 2-Way', 'images/products/rvtpl202.jpg', 'Sports Fit', 2, 1),
('Cargo Track Pants', 'cargo', 'Multi-Pocket Fit', 'images/products/rvtpc404.jpg', 'P.C Cargo', 3, 1),
('Men\'s Sports Shorts', 'shorts', 'Starting ₹275', 'images/products/rvsh104.jpg', 'Shorts & NS', 4, 1),
('Budget Under ₹350', 'flash', 'Factory Direct', 'images/products/rvtpn301.jpg', 'Best Value', 5, 1),
('Top Bestsellers', 'bestseller', 'Rated 4.8★+', 'images/products/rvtpl101.jpg', 'Hot Drops', 6, 1);

-- 10. HERO SLIDER BANNER TABLE
CREATE TABLE IF NOT EXISTS `hero_slides` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `slide_order` INT DEFAULT 1,
    `badge_text` VARCHAR(255) DEFAULT 'Men\'s Track Pants, Lowers & Sportswear Specialists',
    `title` TEXT NOT NULL,
    `description` TEXT NOT NULL,
    `bg_image` TEXT NOT NULL,
    `btn1_text` VARCHAR(100) DEFAULT 'Explore Collection',
    `btn1_link` VARCHAR(255) DEFAULT '#products-section',
    `btn2_text` VARCHAR(100) DEFAULT 'Buy on Amazon & Flipkart',
    `btn2_link` VARCHAR(255) DEFAULT '#marketplace-section',
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `hero_slides` (`id`, `slide_order`, `badge_text`, `title`, `description`, `bg_image`, `btn1_text`, `btn1_link`, `btn2_text`, `btn2_link`, `is_active`) VALUES
(1, 1, 'Men\'s Track Pants, Lowers & Sportswear Specialists', 'RedValley <span class=\"gradient-text\">Men\'s Lowers</span> & Track Pants', '370 GSM P.C Fleece, Taiwan 4-Way Stretch Lycra, Cotton Cargo Track Pants & Sports Shorts starting at ₹275. Multiple colour variants & sizes M to XXL ready to ship!', 'images/hero/hero_mens_joggers.jpg', 'Explore All 10 Styles', '#products-section', 'Buy on Amazon & Flipkart', '#marketplace-section', 1),
(2, 2, 'Factory Direct Pricing • Multiple Colour Variants Ready', 'Built For <span class=\"gradient-text\">Gym, Sports & Daily</span> Comfort', 'Taiwan 4-Way Lycra, N.S Quick-Dry Shorts & Double-Strip Knit Lowers crafted for rugged durability & stretch comfort. Order retail or wholesale directly!', 'images/products/rvtpl202.jpg', 'Shop Lycra & Shorts', '#products-section', 'View Store Assurances', '#marketplace-section', 1);

-- 11. FOOTER COLLECTIONS LINKS TABLE
CREATE TABLE IF NOT EXISTS `footer_collections` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(100) NOT NULL,
    `category_slug` VARCHAR(50) DEFAULT 'all',
    `link_url` VARCHAR(255) DEFAULT '#products-section',
    `sort_order` INT DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `footer_collections` (`id`, `title`, `category_slug`, `link_url`, `sort_order`, `is_active`) VALUES
(1, '370 GSM Fleece Track Pants', 'track-pants', '#products-section', 1, 1),
(2, 'Taiwan 4-Way Lycra Lowers', 'lycra-lowers', '#products-section', 2, 1),
(3, 'P.C Cotton Cargo Lowers', 'cargo', '#products-section', 3, 1),
(4, 'N.S Sports & Double-Strip Shorts', 'shorts', '#products-section', 4, 1),
(5, 'Printed Men\'s Summer Shorts', 'shorts', '#products-section', 5, 1),
(6, 'Factory Deals Under ₹350', 'flash', '#products-section', 6, 1);
