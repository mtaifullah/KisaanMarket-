<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode(["success" => false, "message" => "Invalid Data"]);
    exit();
}

$name = trim($data["name"] ?? "");
$phone = trim($data["phone"] ?? "");
$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";
$role = trim($data["role"] ?? "");
$location = trim($data["location"] ?? "");

if (empty($name) || empty($phone) || empty($password) || empty($role) || empty($location)) {
    echo json_encode(["success" => false, "message" => "All required fields must be filled"]);
    exit();
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$status = ($role === 'admin') ? 'Approved' : 'Pending';

 // Check if email exists
$stmt = mysqli_prepare($connect, "SELECT id FROM users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$check = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($check) > 0) {
    echo json_encode(["success" => false, "message" => "Email already registered."]);
    exit();
}

// Insert
$insertStmt = mysqli_prepare($connect, "INSERT INTO users (name, phone, email, password, role, location, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($insertStmt, "sssssss", $name, $phone, $email, $passwordHash, $role, $location, $status);

if (mysqli_stmt_execute($insertStmt)) {
    echo json_encode(["success" => true, "message" => "Registration Successful. Waiting for Admin Approval."]);
} else {
    echo json_encode(["success" => false, "message" => "Registration Failed: " . mysqli_error($connect)]);
}
?>