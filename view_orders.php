<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders - EBook</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        background-color: #f0e6d2;
        color: #5c4033;
        font-family: 'Georgia', serif;
    }
    .orders-container {
        max-width: 1000px;
        margin: 30px auto;
        background-color: #fffdf7;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.07);
    }
    .navbar { background-color: #3d2b1f; padding: 14px 30px; }
    .navbar-brand { font-size: 28px; color: #d4af37; }
    .navbar-brand span { color: #fff; }
    .nav-link { color: #f5deb3 !important; padding: 0.5rem 1rem; transition: 0.3s; }
    .nav-link:hover { background-color: #6f4e37; border-radius: 5px; }
    h2 { text-align: center; margin-bottom: 30px; }
    .order-box {
        border: 1px solid #d4af37;
        border-left: 6px solid #d4af37;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        background-color: #f9f5ec;
    }
    .order-box h5 { margin-bottom: 15px; }
    .status-badge {
        font-size: 0.9rem;
        padding: 5px 10px;
        border-radius: 5px;
        color: white;
    }
    .pending { background-color: #c77f00; }
    .delivered { background-color: #28a745; }
    .cancelled { background-color: #dc3545; }
    .btn-dashboard {
        background-color: #3d2b1f;
        color: #fff;
        font-weight: 500;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 15px 0 0 20px;
    }
    .btn-dashboard:hover {
        background-color: #5c4033;
        color: #ffd700;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .footer {
        background-color: #3e2723;
        color: #deb887;
        padding: 40px 0;
    }
    .footer a { color: #deb887; text-decoration: none; }
    .footer a:hover { text-decoration: underline; }
    .social-icons a {
        font-size: 20px;
        margin-right: 15px;
        color: #deb887;
        transition: color 0.3s ease;
    }
    .social-icons a:hover { color: #fff; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">📚 <span>E</span>BOOK</a>
        <div class="d-flex align-items-center justify-content-center flex-grow-1 gap-3">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link" href="about.php">About</a>
            <a class="nav-link" href="books.php">Books</a>
            <a class="nav-link" href="competitions.php">Competitions</a>
            <a class="nav-link" href="contact.php">Contact</a>
            <a class="nav-link" href="register.php">Login</a>
        </div>
        <div>
            <a href="cart.php" class="d-inline-flex justify-content-center align-items-center" style="width: 40px; height: 40px; border-radius: 50%; background-color: #deb887; color: #6f4e37; font-size: 18px; text-decoration: none; transition: background-color 0.3s ease;">
                <i class="fas fa-shopping-cart"></i>
            </a>
        </div>
    </div>
</nav>

<a href="user_dashboard.php" class="btn-dashboard">⬅ Back to Dashboard</a>

<div class="container orders-container">
    <h2>📦 My Orders</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="order-box">
                <h5>🧾 Order #<?= $row['id'] ?> 
                    <span class="float-end text-muted"><?= date("d M Y, h:i A", strtotime($row['order_date'])) ?></span>
                </h5>
                <p><strong>Items:</strong><br><?= nl2br(htmlspecialchars($row['items'])) ?></p>
                <p><strong>Total:</strong> Rs. <?= number_format($row['total']) ?></p>
                <p><strong>Payment Method:</strong> <?= htmlspecialchars($row['payment_method']) ?></p>
                <p><strong>Status:</strong>
                    <?php
                        $status = strtolower($row['status']);
                        $badgeClass = match($status) {
                            'pending'   => 'pending',
                            'delivered' => 'delivered',
                            'cancelled' => 'cancelled',
                            default     => 'pending'
                        };
                    ?>
                    <span class="status-badge <?= $badgeClass ?>"><?= ucfirst($row['status']) ?></span>
                </p>

                <?php if ($row['paid'] == 1): ?>
                    <a href="download_book.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success mt-2">📥 Download PDF</a>
                <?php else: ?>
                    <p class="text-muted mt-2">⛔ PDF download available after payment confirmation.</p>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-warning">You haven't placed any orders yet.</div>
    <?php endif; ?>
</div>

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>About EBook</h5>
                <p>EBook is your gateway to knowledge. Read from a rich collection of digital books, join competitions, and become part of a vibrant community of readers.</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="books.php">Browse Books</a></li>
                    <li><a href="competitions.php">Competitions</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Contact Us</h5>
                <p>Email: support@ebook.com</p>
                <p>Phone: +123-456-7890</p>
                <div class="social-icons mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <hr style="border-color: rgba(222,184,135, 0.4);">
        <div class="text-center">
            <small>&copy; 2025 EBook. All rights reserved.</small>
        </div>
    </div>
</footer>

</body>
</html>
