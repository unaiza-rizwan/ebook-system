<?php
include 'auth_check.php';
include 'db_config.php';

// Check if book id is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ Invalid book ID.");
}

$book_id = (int)$_GET['id'];

// Get book record to delete files
$stmt = $conn->prepare("SELECT pdf_path, image FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ Book not found.");
}

$book = $result->fetch_assoc();

// Delete PDF file if exists
if (!empty($book['pdf_path'])) {
    $pdf_full_path = __DIR__ . '/' . $book['pdf_path'];
    if (file_exists($pdf_full_path)) {
        unlink($pdf_full_path);
    }
}

// Delete image file if exists
if (!empty($book['image'])) {
    $image_full_path = __DIR__ . '/' . $book['image'];
    if (file_exists($image_full_path)) {
        unlink($image_full_path);
    }
}

// Delete book record from DB
$stmt2 = $conn->prepare("DELETE FROM books WHERE id = ?");
$stmt2->bind_param("i", $book_id);
$stmt2->execute();

if ($stmt2->affected_rows > 0) {
    header("Location: dashboard.php?msg=Book+deleted+successfully");
    exit;
} else {
    die("❌ Failed to delete book.");
}
