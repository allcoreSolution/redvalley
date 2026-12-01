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
    `sizes` VARCHAR(255) DEFAULT 'S, M, L, XL, XXL',
    `fabric` TEXT,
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

-- 4. Core Store Products with Cost Price (Profit Tracking)
INSERT INTO `products` (`id`, `title`, `brand`, `category`, `price`, `cost_price`, `mrp`, `vendor_id`, `rating`, `reviews`, `badge`, `badge_text`, `primary_image`, `secondary_image`, `sizes`, `fabric`, `description`, `stock_count`) VALUES
(1, 'Maroon Embroidered Anarkali Kurti & Pant Set with Dupatta', 'RedValley', 'ethnic', 899.00, 420.00, 2499.00, 2, 4.8, 2410, 'bestseller', 'Bestseller', 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=700&q=80', 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=700&q=80', 'S, M, L, XL, XXL', 'Pure Cotton Blend with Gold Gotta Patti Work', 'Grace any festive celebration with our iconic RedValley Maroon Anarkali. Crafted with soft breathable cotton, delicate zari embroidery on the yoke, and paired with matching straight pants and a flowy chiffon dupatta.', 45),
(2, 'Floral Printed Tiered Georgette Western Maxi Dress', 'RedValley', 'western', 749.00, 340.00, 1899.00, 4, 4.7, 1850, 'amazon', 'Amazon Prime Pick', 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=700&q=80', 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=700&q=80', 'XS, S, M, L, XL', 'Premium Poly-Georgette with Soft Crepe Lining', 'Float through brunch dates or evening get-togethers in this lightweight tiered maxi dress. Features a flattering V-neckline, smocked waist for the perfect cinch, and fluttering ruffles.', 32),
(3, 'Chic Rose Dust Satin 2-Piece Notch Collar Co-ord Set', 'RedValley', 'coord', 999.00, 460.00, 2999.00, 4, 4.9, 940, 'hot', 'Top Trending', 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=700&q=80', 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=700&q=80', 'S, M, L, XL', 'Heavy Korean Glossy Satin Blend', 'Turn heads effortlessly! RedValley signature co-ord set comes with a tailored button-down notch collar blazer shirt and relaxed high-waist straight fit trousers.', 28),
(4, 'Men\'s Classic Slim-Fit Mandarin Collar Pure Linen Shirt', 'RedValley', 'men', 649.00, 290.00, 1499.00, 2, 4.6, 3120, 'flipkart', 'Flipkart Bestseller', 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=700&q=80', 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=700&q=80', '38 (M), 40 (L), 42 (XL), 44 (XXL)', '100% Breathable Organic Cotton-Linen', 'Elevated casual sophistication. Our classic linen shirt features a stylish mandarin neck, curved hemline, and anti-shrink enzyme wash finish.', 50),
(5, 'Ruby Red Embroidered Festive Silk Blend Saree with Blouse', 'RedValley', 'saree', 1199.00, 580.00, 3499.00, 1, 4.8, 1420, 'bestseller', 'Festive Hit', 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=700&q=80', 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=700&q=80', 'Free Size (5.5m + 0.8m Blouse)', 'Soft Kanjeevaram Art Silk with Woven Zari Border', 'A timeless masterpiece designed for weddings and festivities. Rich crimson red base with golden floral zari jaal and a designer heavy pallu.', 19),
(6, 'Lucknowi Handcrafted Chikankari Straight Cotton Kurti', 'RedValley', 'ethnic', 499.00, 220.00, 1299.00, 3, 4.7, 4890, 'hot', 'Factory Bestseller', 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=700&q=80', 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=700&q=80', 'S, M, L, XL, XXL, 3XL', '100% Cambric Mulmul Cotton', 'Traditional Lucknowi craftsmanship meets everyday modern comfort. Intricate floral bakhiya and phanda embroidery across front panel.', 64),
(7, 'Men\'s Royal Festive Jacquard Nehru Jacket & Kurta Set', 'RedValley', 'men', 1249.00, 590.00, 3299.00, 1, 4.8, 820, 'amazon', 'Amazon Choice', 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=700&q=80', 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=700&q=80', '38, 40, 42, 44', 'Banarasi Silk Blend Jacquard', 'Complete your ethnic dapper look for weddings, Diwali, and poojas. Includes a structured textured Nehru Modi jacket, straight knee-length kurta, and churidar pajama.', 22),
(8, 'Lavender Bloom Smocked Fit & Flare Midi Dress', 'RedValley', 'western', 599.00, 270.00, 1499.00, 4, 4.6, 1270, 'flipkart', 'Flipkart Trend', 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=700&q=80', 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=700&q=80', 'S, M, L, XL', 'Cotton-Rayon Dobby Blend', 'Pastel elegance at its finest. Featuring stretchable smocked bodice, sweetheart neck with puff sleeves, and a breezy A-line flare.', 38)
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
('Women Ethnic', 'ethnic', 'Up to 60% OFF', 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=300&q=80', 'Kurtis & Sets', 1, 1),
('Western Dresses', 'western', 'Starting ₹399', 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=300&q=80', 'Dresses', 2, 1),
('Men\'s Fashion', 'men', 'Min. 40% OFF', 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=300&q=80', 'Shirts & Formals', 3, 1),
('Co-ord Sets', 'coord', 'Top Trending', 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=300&q=80', 'Co-Ords', 4, 1),
('Festive Sarees', 'saree', 'Amazon Choice', 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=300&q=80', 'Sarees', 5, 1),
('Budget Deal Zone', 'flash', 'Meesho Best Value', 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=300&q=80', 'Under ₹699', 6, 1);

-- 10. HERO SLIDER BANNER TABLE
CREATE TABLE IF NOT EXISTS `hero_slides` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `hero_slides` (`id`, `slide_order`, `badge_text`, `title`, `description`, `bg_image`, `btn1_text`, `btn1_link`, `btn2_text`, `btn2_link`, `is_active`) VALUES
(1, 1, 'Certified 100% Genuine Designer Fashion', 'RedValley <span class=\"gradient-text\">Signature</span> Festive & Streetwear', 'Upgrade your everyday wardrobe with our trending Kurtis, stylish Western Co-ords & Men\'s Formals. Also order with lightning-fast delivery via Amazon Prime & Flipkart Assured!', 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1800&q=80', 'Explore RedValley Collection', '#products-section', 'Buy on Amazon & Flipkart', '#marketplace-section', 1),
(2, 2, 'Trending Festive & Everyday Styles at Factory Direct Prices', 'Budget Friendly <span class=\"gradient-text\">Luxury Everyday</span> Looks', 'Pure Cotton Anarkalis, Chikankari sets, and Designer Satin Westerns starting at just ₹499. Verified genuine fabrics.', 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1800&q=80', 'Shop Trending Ethnic Wear', '#products-section', 'View Verified Reviews', '#marketplace-section', 1);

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
(1, 'Kurtis & Suit Sets', 'ethnic', '#products-section', 1, 1),
(2, 'Western Maxi Dresses', 'western', '#products-section', 2, 1),
(3, 'Satin Co-ord Sets', 'coord', '#products-section', 3, 1),
(4, 'Men\'s Casual Shirts', 'men', '#products-section', 4, 1),
(5, 'Designer Georgette Sarees', 'saree', '#products-section', 5, 1),
(6, 'Flash Deals Under ₹699', 'flash', '#products-section', 6, 1);
