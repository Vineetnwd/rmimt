<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Change this based on local environment
define('DB_NAME', 'rmimt_db');

// Site Configuration
define('SITE_NAME', 'R M Institute of Management and Technology');
define('SITE_SHORT_NAME', 'RMIMT');
define('SITE_PHONE', '+91-9608918184');
define('SITE_EMAIL', 'rmpc.gopalganj@gmail.com');
define('SITE_WEBSITE', 'rmimt.org');
define('SITE_ADDRESS', 'Bishambhrapur, Manjhagarh, Gopalganj, Bihar - 841427');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("ERROR: Could not connect to database. " . $e->getMessage());
}

// Utility function to sanitize input
function sanitize($input)
{
    return htmlspecialchars(strip_tags(trim($input)));
}

// Check if admin is logged in
function isAdminLoggedIn()
{
    return isset($_SESSION['admin_id']);
}

// Require login
function requireLogin()
{
    if (!isAdminLoggedIn()) {
        header("Location: ../admin/login.php");
        exit;
    }
}
?>