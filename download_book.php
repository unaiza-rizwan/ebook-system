<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    die("⛔ Access denied. Please log in.");
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$order_id) {
    die("❌ Invalid order ID.");
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? AND paid = 1");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order_result = $stmt->get_result();

if ($order_result->num_rows === 0) {
    die("⛔ Either the order is unpaid or it doesn't belong to you.");
}

$order = $order_result->fetch_assoc();

// Extract book title
preg_match('/^(.*?) \(Qty:/', $order['items'], $matches);
$book_title = $matches[1] ?? '';

if (!$book_title) {
    die("❌ Could not detect book title from order.");
}

$stmt2 = $conn->prepare("SELECT * FROM books WHERE title = ?");
$stmt2->bind_param("s", $book_title);
$stmt2->execute();
$book_result = $stmt2->get_result();

if ($book_result->num_rows === 0) {
    die("❌ Book not found.");
}

$book = $book_result->fetch_assoc();
$pdf_path = $book['pdf_path'] ?? '';

if (empty($pdf_path)) {
    die("❌ PDF file not found in database for this book.");
}

$pdf_full_path = realpath(__DIR__ . '/' . $pdf_path);

if (!$pdf_full_path || !file_exists($pdf_full_path)) {
    die("❌ PDF file not found at path: " . __DIR__ . '/' . $pdf_path);
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($pdf_full_path) . '"');
readfile($pdf_full_path);
exit;
