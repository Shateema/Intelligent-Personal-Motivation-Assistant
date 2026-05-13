<?php
// db_connect.php
// ── Shared database connection — require_once this in every PHP file ──

$host   = 'localhost';
$dbname = 'motivation_db';
$user   = 'root';
$pass   = '';           // Change for production

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    // Do not expose raw error in production
    error_log('DB Connection Failed: ' . $conn->connect_error);
    die(json_encode(['error' => 'Database connection failed. Please try again later.']));
}

$conn->set_charset('utf8mb4');
?>
