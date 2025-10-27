<?php
include 'config.php';
header("Content-Type: application/json");
require_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->name) && !empty($data->blood_group) && !empty($data->contact)) {
    $stmt = $conn->prepare("INSERT INTO donors (name, blood_group, contact, location) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$data->name, $data->blood_group, $data->contact, $data->location ?? null])) {
        echo json_encode(["status" => "success", "message" => "Donor added"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to add donor"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
}
?>
