<?php

session_start();

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin) {
    header("Access-Control-Allow-Origin: " . $origin);
} else {
    header("Access-Control-Allow-Origin: *");
}
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

include("connection.php");

if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode(["success" => false, "message" => "No data received"]);
    exit();
}

$id = (int) ($data["id"] ?? 0);
$status = trim($data["status"] ?? "");

if ($id <= 0 || $status === "") {
    echo json_encode(["success" => false, "message" => "Invalid data"]);
    exit();
}

$stmt = mysqli_prepare($connect, "UPDATE users SET status = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $status, $id);
$result = mysqli_stmt_execute($stmt);

echo json_encode(["success" => $result, "message" => $result ? "Status Updated Successfully" : "Failed to Update Status"]);

?>