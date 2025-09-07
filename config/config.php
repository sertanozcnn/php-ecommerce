<?php declare(strict_types=1); ?>

<?php
$dbHost = 'localhost';
$dbName = 'ecommerce';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Hata modunu istisna yap
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch tipi
            PDO::ATTR_EMULATE_PREPARES => false, // Gerçek prepared statement kullan
        ]
    );
} catch (PDOException $e) {
    // Bağlantı hatası olursa temiz bir mesaj die("Database connection failed: " . $e->getMessage());
}

// ==================== // URL Definitions // ====================

define('BASE_URL', 'http://localhost/ecommerce/');
define('ADMIN_URL', BASE_URL . 'admin/');
define('SMTP_HOST', 'sandbox.smtp.mailtrap.io');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '9670c19adc6e1b');
define('SMTP_PASSWORD', 'b0913677d394be');
define('SMTP_ENCRYPTION', 'tls');
define('SMTP_FROM', 'no-reply@yourdomain.com');


?>