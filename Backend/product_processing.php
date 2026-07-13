<?php
/*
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

$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $quantity    = intval($_POST['quantity'] ?? 0);
    $category    = trim($_POST['category'] ?? 'vegetables');
    $unit        = trim($_POST['unit'] ?? 'kg');
    $arrival     = trim($_POST['arrival'] ?? '');

    if (empty($name) || $price <= 0) {
        echo json_encode(["success" => false, "message" => "Name and price are required"]);
        exit();
    }

    $stmt = mysqli_prepare($connect, 
        "INSERT INTO products (name, description, price, quantity, category, unit, arrival) 
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    
    mysqli_stmt_bind_param($stmt, "ssdisss", $name, $description, $price, $quantity, $category, $unit, $arrival);
    
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["success" => true, "message" => "Product added successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to add product: " . mysqli_error($connect)]);
    }

} elseif ($action === 'read') {
    $result = mysqli_query($connect, "SELECT * FROM products ORDER BY id DESC");
    $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
    echo json_encode(["success" => true, "products" => $products]);

} else {
    echo json_encode(["success" => false, "message" => "Invalid action"]);
}
?>*/
<?php

die("THIS IS THE REAL PRODUCT_PROCESSING.PHP");