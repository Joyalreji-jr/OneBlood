<?php
header("Content-Type: application/json");
require_once "../config/database.php";

$stmt = $conn->prepare("SELECT * FROM donors ORDER BY created_at DESC");
$stmt->execute();
$donors = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($donors);
?>
