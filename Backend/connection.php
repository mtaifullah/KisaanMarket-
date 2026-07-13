<?php

$host = getenv("DB_HOST") ?: "localhost";
$user = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASSWORD") ?: "";
$db = getenv("DB_DATABASE") ?: "kisaan_market";

$connect = mysqli_connect($host, $user, $password, $db);

if (!$connect) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . mysqli_connect_error()
    ]);
    exit();
}

mysqli_query($connect, "CREATE DATABASE IF NOT EXISTS $db");
mysqli_select_db($connect, $db);
mysqli_set_charset($connect, "utf8mb4");

$ensureColumn = function ($table, $column, $definition) use ($connect) {
    $check = mysqli_query($connect, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    if (mysqli_num_rows($check) === 0) {
        mysqli_query($connect, "ALTER TABLE `$table` ADD COLUMN `$column` $definition");
    }
};

$createProductsTable = "
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT DEFAULT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  quantity INT NOT NULL DEFAULT 0,
  category VARCHAR(50) NOT NULL DEFAULT 'vegetables',
  unit VARCHAR(50) NOT NULL DEFAULT 'kg',
  arrival VARCHAR(100) DEFAULT NULL,
  image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
";

$createUsersTable = "
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(255) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL,
  location VARCHAR(100) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
";

mysqli_query($connect, $createProductsTable);
mysqli_query($connect, $createUsersTable);

$ensureColumn('products', 'description', 'TEXT DEFAULT NULL');
$ensureColumn('products', 'category', "VARCHAR(50) NOT NULL DEFAULT 'vegetables'");
$ensureColumn('products', 'unit', "VARCHAR(50) NOT NULL DEFAULT 'kg'");
$ensureColumn('products', 'arrival', 'VARCHAR(100) DEFAULT NULL');
$ensureColumn('products', 'image', 'VARCHAR(255) DEFAULT NULL');
$ensureColumn('users', 'role', "VARCHAR(50) NOT NULL DEFAULT 'buyer'");

$seedProducts = mysqli_query($connect, "SELECT COUNT(*) AS count FROM products");
$seedCount = mysqli_fetch_assoc($seedProducts)['count'];

if ((int) $seedCount === 0) {
    $seedSql = "
    INSERT INTO products (name, description, price, quantity, category, unit, arrival, image) VALUES
    ('Fresh Tomatoes', 'Juicy farm tomatoes perfect for cooking and salads.', 120, 50, 'vegetables', 'kg', 'Freshly harvested today', 'crop1.jpg'),
    ('Sweet Mangoes', 'Sweet and juicy mangoes from the orchard.', 250, 40, 'fruits', 'kg', 'Arriving this morning', 'fruit.jpg'),
    ('Green Spinach', 'Tender leafy greens packed with nutrition.', 80, 30, 'vegetables', 'kg', 'Available now', 'veg.jpg'),
    ('Apples', 'Crisp red apples from local farms.', 180, 45, 'fruits', 'kg', 'Fresh from the farm', 'crop2.webp')
    ";
    mysqli_query($connect, $seedSql);
}

?>