<?php

session_start();

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin) {
    header("Access-Control-Allow-Origin: " . $origin);
} else {
    header("Access-Control-Allow-Origin: *");
}
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

include("connection.php");

$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"];
$password = $data["password"];

// Find user by email
$sql = "SELECT * FROM users WHERE email='$email'";

$result = mysqli_query($connect, $sql);

if(mysqli_num_rows($result) == 0){

    echo json_encode([
        "success" => false,
        "message" => "Invalid Email or Password"
    ]);

    exit();
}

$user = mysqli_fetch_assoc($result);

// Verify password
if(!password_verify($password, $user["password"])){

    echo json_encode([
        "success" => false,
        "message" => "Invalid Email or Password"
    ]);

    exit();
}

// Check account status
if($user["status"] == "Pending"){

    echo json_encode([
        "success" => false,
        "message" => "Your account is waiting for admin approval."
    ]);

    exit();
}

if($user["status"] == "Rejected"){

    echo json_encode([
        "success" => false,
        "message" => "Your registration request has been rejected."
    ]);

    exit();
}

// Login successful
unset($user['password']);
$_SESSION['user'] = $user;

echo json_encode([
    "success" => true,
    "message" => "Login Successful",
    "user" => $user
]);

?>