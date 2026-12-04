<?php
/**
 * RedValley Fashion - Men's Track Pants, Lowers & Sportswear Storefront
 * XAMPP / Apache Entrypoint
 */

// Ensure database & generated local product images are bootstrapped before rendering
require_once __DIR__ . '/database/db.php';
getDB();

// Force browser to always fetch fresh content without aggressive HTTP caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// If requested directly through Apache/PHP, serve index.html
if (file_exists(__DIR__ . '/index.html')) {
    include_once __DIR__ . '/index.html';
} else {
    echo "<h1>RedValley Fashion</h1><p>index.html not found.</p>";
}
?>
