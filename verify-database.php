<?php
header('Content-Type: application/json; charset=utf-8');
mb_internal_encoding('UTF-8');

$conn = new mysqli('localhost', 'root', '', 'saymon');
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $conn->connect_error]));
}

// Check products count
$result = $conn->query('SELECT COUNT(*) as count FROM products');
$row = $result->fetch_assoc();
$products_count = $row['count'];

// Check database charset
$result = $conn->query('SELECT @@character_set_database, @@character_set_connection, @@character_set_client');
$charset_info = $result->fetch_assoc();

// Get sample products
$result = $conn->query('SELECT id, name, category FROM products LIMIT 3');
$sample_products = [];
while ($row = $result->fetch_assoc()) {
    $sample_products[] = $row;
}

echo json_encode([
    'status' => 'success',
    'products_count' => intval($products_count),
    'database_charset' => $charset_info['@@character_set_database'],
    'connection_charset' => $charset_info['@@character_set_connection'],
    'client_charset' => $charset_info['@@character_set_client'],
    'sample_products' => $sample_products
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$conn->close();
?>
