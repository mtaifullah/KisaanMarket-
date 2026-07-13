<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "connection.php";

$id = $_GET["id"] ?? "";

$sql = $id !== ""
    ? "SELECT * FROM products WHERE id = '$id' LIMIT 1"
    : "SELECT * FROM products ORDER BY id DESC";

$result = mysqli_query($connect, $sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "error" => mysqli_error($connect)
    ]);
    exit();
}

$products = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode($id !== "" ? ($products[0] ?? null) : $products);
?>