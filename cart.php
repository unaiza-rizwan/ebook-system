<?php
session_start();

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

// Handle quantity update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['increase_qty'])) {
    $index = $_POST['item_index'];
    $_SESSION['cart'][$index]['quantity'] += 1;
  }

  if (isset($_POST['decrease_qty'])) {
    $index = $_POST['item_index'];
    $_SESSION['cart'][$index]['quantity'] = max(1, $_SESSION['cart'][$index]['quantity'] - 1);
  }

  if (isset($_POST['remove_item'])) {
    $index = $_POST['item_index'];
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex
  }
}

// Shipping calculator
function calculateShipping($totalWeightKg) {
  if ($totalWeightKg <= 0.2) return 50;
  if ($totalWeightKg <= 0.5) return 80;
  if ($totalWeightKg <= 1)   return 120;
  return 200;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0e6d2;
      font-family: 'Georgia', serif;
    }
    .cart-container {
      max-width: 1000px;
      margin: 60px auto;
      padding: 20px;
      background: #fffaf3;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(90, 70, 50, 0.1);
    }
     .navbar {
      background-color: #3d2b1f;
      padding: 14px 30px;
    }
    .navbar-brand {
      font-size: 28px;
      color: #d4af37;
    }
    .navbar-brand span {
      color: #fff;
    }
    .nav-link {
      color: #f5deb3 !important;
      padding: 0.5rem 1rem;
      transition: 0.3s;
    }
    .nav-link:hover {
      background-color: #6f4e37;
      border-radius: 5px;
    }
    .table th, .table td {
      vertical-align: middle;
      text-align: center;
    }
    .btn-darkbrown {
      background-color: #3d2b1f;
      color: #f5deb3;
    }
    .btn-darkbrown:hover {
      background-color: #5a3a29;
    }
    h2 {
      color: #3d2b1f;
      text-align: center;
      margin-bottom: 30px;
    }
    .qty-column {
  min-width: 150px;
}

.qty-controls {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
}


    .footer {
      background-color: #3e2723;
      color: #deb887;
      padding: 40px 0;
    }
    .footer a {
      color: #deb887;
      text-decoration: none;
    }
    .footer a:hover {
      text-decoration: underline;
    }
    .social-icons a {
      font-size: 20px;
      margin-right: 15px;
      color: #deb887;
      transition: color 0.3s ease;
    }
    .social-icons a:hover {
      color: #fff;
    }
    @media (max-width: 768px) {
      .footer h5 {
        margin-top: 20px;
      }
    }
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

      <a href="cart.php" class="d-inline-flex justify-content-center align-items-center"
         style="width: 40px; height: 40px; border-radius: 50%; background-color: #deb887; color: #6f4e37; font-size: 18px; text-decoration: none;">
        <span class="position-relative">
          <i class="fas fa-shopping-cart"></i>
          <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark"
                style="font-size: 12px; min-width: 18px;">0</span>
        </span>
      </a>
    </div>
  </div>
</nav>

<?php if (isset($_SESSION['message'])): ?>
  <div class="alert alert-success text-center"><?= $_SESSION['message'] ?></div>
  <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<div class="container cart-container">
  <h2> Your Shopping Cart</h2>

  <?php if (empty($_SESSION['cart'])): ?>
    <div class="alert alert-warning text-center">Your cart is empty.</div>
  <?php else: ?>
    <table class="table table-bordered">
      <thead class="table-light">
        <tr>
          <th>Book</th>
          <th>Format</th>
          <th>Price</th>
          <th>Qty</th>
          <th>Shipping</th>
          <th>Total</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
                        <?php
        $grandTotal = 0;
        foreach ($_SESSION['cart'] as $index => $item):
          $title    = $item['title'] ?? 'Untitled';
          $format   = $item['format'] ?? 'PDF';
          $price    = $item['price'] ?? 0;
          $qty      = $item['quantity'] ?? 1;
          $weight   = $item['weight'] ?? 0;              // Stored weight (per unit)
          $shipping = $item['shipping'] ?? 0;            // Stored total shipping for this item

          $item_total = ($price * $qty) + $shipping;
          $grandTotal += $item_total;
        ?>
        <tr>
          <td><?= htmlspecialchars($title) ?></td>
          <td><?= htmlspecialchars($format) ?></td>
          <td>Rs. <?= number_format($price) ?></td>
          <td class="qty-column">
            <div class="qty-controls">
              <form method="POST">
                <input type="hidden" name="item_index" value="<?= $index ?>">
                <button name="decrease_qty" class="btn btn-sm btn-outline-secondary">−</button>
              </form>

              <span class="fw-bold"><?= $qty ?></span>

              <form method="POST">
                <input type="hidden" name="item_index" value="<?= $index ?>">
                <button name="increase_qty" class="btn btn-sm btn-outline-secondary">+</button>
              </form>
            </div>
          </td>
          <td>
            Rs. <?= number_format($shipping) ?><br>
            <small class="text-muted">(Weight: <?= number_format($weight * $qty, 2) ?> kg)</small>
          </td>
          <td><strong>Rs. <?= number_format($item_total) ?></strong></td>
          <td>
            <form method="POST">
              <input type="hidden" name="item_index" value="<?= $index ?>">
              <button name="remove_item" class="btn btn-danger btn-sm">Remove</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="5" class="text-end"><strong>Grand Total:</strong></td>
          <td colspan="2"><strong>Rs. <?= number_format($grandTotal) ?></strong></td>
        </tr>
      </tfoot>
    </table>

    <div class="text-center mt-4">
      <a href="checkout.php" class="btn btn-darkbrown btn-lg">Proceed to Checkout</a>
    </div>
  <?php endif; ?>
</div>

<!-- ✅ Footer -->
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <h5>About EBook</h5>
        <p>
          EBook is your gateway to knowledge. Read from a rich collection of digital books,
          join competitions, and become part of a vibrant community of readers.
        </p>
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
        <p>Email: ebook.systems3@gmail.com</p>
        <p>Phone: +92 32145 67890</p>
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
