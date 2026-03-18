<?php
// ============================================================
//  config/db.php  –  Database connection (PDO)
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'kasozi_furniture');
define('DB_USER', 'root');        // Change for production
define('DB_PASS', '');            // Change for production
define('DB_CHARSET', 'utf8mb4');

// Site configuration
define('SITE_NAME', 'Kasozi Home Furniture');
define('SITE_URL', 'http://localhost/furniture_site');  // Change for live
define('SITE_EMAIL', 'info@kasozifurniture.ug');
define('WHATSAPP_NUMBER', '256700000000');  // Without +

// Flutterwave Keys (get from dashboard.flutterwave.com)
define('FLW_PUBLIC_KEY', 'FLWPUBK_TEST-xxxxxxxxxxxxxxxxxxxx-X');
define('FLW_SECRET_KEY', 'FLWSECK_TEST-xxxxxxxxxxxxxxxxxxxx-X');
define('FLW_ENCRYPTION_KEY', 'xxxxxxxxxxxxxxxx');

// PHPMailer SMTP (optional - uses mail() if not configured)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'your@gmail.com');
define('SMTP_PASS', 'your_app_password');
define('SMTP_PORT', 587);

// Currency
define('CURRENCY', 'UGX');
define('CURRENCY_SYMBOL', 'USh');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // In production, log this, don't display
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}
