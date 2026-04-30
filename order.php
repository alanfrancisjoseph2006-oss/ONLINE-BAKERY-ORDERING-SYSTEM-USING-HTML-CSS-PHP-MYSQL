<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: menu.html');
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$location = trim($_POST['location'] ?? '');
$items = [
    'choco_cake' => ['name' => 'Chocolate Truffle Cake', 'price' => 500],
    'black_forest' => ['name' => 'Black Forest Cake', 'price' => 600],
    'croissant' => ['name' => 'Butter Croissant', 'price' => 120],
    'garlic_bread' => ['name' => 'Cheesy Garlic Bread', 'price' => 150],
    'cookies' => ['name' => 'Chocolate Chip Cookies', 'price' => 100],
    'donuts' => ['name' => 'Glazed Donuts', 'price' => 80],
];

if ($name === '' || $phone === '' || $location === '') {
    die('Please fill in all customer details.');
}

$conn = db_connect();
$conn->begin_transaction();

try {
    $stmt = $conn->prepare('INSERT INTO orders (customer_name, customer_phone, customer_location, total_price, created_at) VALUES (?, ?, ?, ?, NOW())');
    if (!$stmt) {
        throw new Exception($conn->error);
    }

    $totalPrice = 0;
    foreach ($items as $key => $item) {
        $count = isset($_POST[$key]) ? (int)$_POST[$key] : 0;
        if ($count > 0) {
            $totalPrice += $item['price'] * $count;
        }
    }

    $stmt->bind_param('ssdi', $name, $phone, $location, $totalPrice);
    $stmt->execute();
    $orderId = $stmt->insert_id;
    $stmt->close();

    $itemStmt = $conn->prepare('INSERT INTO order_items (order_id, item_name, item_price, quantity) VALUES (?, ?, ?, ?)');
    if (!$itemStmt) {
        throw new Exception($conn->error);
    }

    foreach ($items as $key => $item) {
        $quantity = isset($_POST[$key]) ? (int)$_POST[$key] : 0;
        if ($quantity > 0) {
            $itemStmt->bind_param('isdi', $orderId, $item['name'], $item['price'], $quantity);
            $itemStmt->execute();
        }
    }

    $itemStmt->close();
    $conn->commit();

    echo '<!DOCTYPE html><html><head><title>Order Confirmed</title><link rel="stylesheet" href="../style.css"></head><body>';
    echo '<header><h1>Sweet Treats Bakery</h1></header>';
    echo '<section><h2>Thank you, ' . htmlspecialchars($name) . '!</h2>';
    echo '<p>Your order has been received. Total: ₹' . number_format($totalPrice, 2) . '</p>';
    echo '<a href="../index.html">Back to Home</a></section></body></html>';
} catch (Exception $e) {
    $conn->rollback();
    die('Error processing order: ' . htmlspecialchars($e->getMessage()));
}
