<?php
session_start();
include 'db_connect.php';


header('Content-Type: application/json');


if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $_SESSION['user_id'];
$district = $data['district'] ?? '';
$n = $data['N'] ?? 0;
$p = $data['P'] ?? 0;
$k = $data['K'] ?? 0;
$ph = $data['ph'] ?? 0;
$crop = $data['crop'] ?? '';
$advice = $data['advice'] ?? '';

$sql = "INSERT INTO soil_reports (user_id, district, n_level, p_level, k_level, ph_level, predicted_crop, ai_advice) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("isddddss", $user_id, $district, $n, $p, $k, $ph, $crop, $advice);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}

$stmt->close();
$conn->close();
?>