<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.html');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    die('Please fill in all fields.');
}

$conn = db_connect();
$stmt = $conn->prepare('INSERT INTO messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())');
$stmt->bind_param('sss', $name, $email, $message);
$stmt->execute();
$stmt->close();
$conn->close();

echo '<!DOCTYPE html><html><head><title>Message Sent</title><link rel="stylesheet" href="../style.css"></head><body>';
echo '<header><h1>Sweet Treats Bakery</h1></header>';
echo '<section><h2>Thank you for reaching out!</h2>';
echo '<p>We have received your message and will respond soon.</p>';
echo '<a href="../index.html">Back to Home</a></section></body></html>';
