<?php
include 'config.php';
$host = "localhost";
$db_name = "babout_db";
$username = "root";
$password = ""; // Default XAMPP MySQL password is empty

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
    exit;
}
?>
