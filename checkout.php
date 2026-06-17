<?php
session_start();
include 'db_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// require login
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
  $_SESSION['message'] = "❌ Please login to place an order.";
  header("Location: login.php");
  exit;
}

$msg = '';
$cart = $_SESSION['cart'] ?? [];

// Handle POST (place order)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $payment_method = $_POST['payment_method'] ?? '';
  $user_id = $_SESSION['user_id'];

  // If Online Payment, fetch card fields
  $card_number = trim($_POST['card_number'] ?? '');
  $expiry      = trim($_POST['expiry'] ?? '');
  $cvv         = trim($_POST['cvv'] ?? '');

  // Basic server-side validation
  if (empty($cart) || !$name || !$email || !$address || !$payment_method) {
    $msg = "❌ Please fill in all fields and ensure your cart is not empty.";
    $_SESSION['message'] = $msg;
    header("Location: checkout.php");
    exit;
  }

  // If Online Payment chosen, require card fields and validate dummy values
  if ($payment_method === 'Online Payment') {
    // Basic format checks
    $card_digits = preg_replace('/\D+/', '', $card_number);
    if (strlen($card_digits) < 13 || strlen($card_digits) > 19) {
      $_SESSION['message'] = "❌ Invalid card number format.";
      header("Location: checkout.php");
      exit;
    }
    if (!preg_match('/^\d{3,4}$/', $cvv)) {
      $_SESSION['message'] = "❌ Invalid CVV format.";
      header("Location: checkout.php");
      exit;
    }

    // Dummy authorization logic: accept only this test card
    if ($card_digits !== '4111111111111111' || $cvv !== '123') {
      $_SESSION['message'] = "❌ Payment failed — invalid test card. Use Card: 4111111111111111 and CVV: 123.";
      header("Location: checkout.php");
      exit;
    }
    // If we reach here, treat as successful payment
    $paid = 1;
    $status = 'Paid';
  } else {
    // COD
    $paid = 0;
    $status = 'Pending';
  }

  // Build order details
  $total_price = 0;
  $items_list = '';
  foreach ($cart as $item) {
    $line_total = ($item['price'] * $item['quantity']) + ($item['shipping'] ?? 0);
    $total_price += $line_total;
    $items_list .= "{$item['title']} (Qty: {$item['quantity']}), ";
  }

  $order_date = date('Y-m-d H:i:s');

  // Insert order
  $stmt = $conn->prepare("INSERT INTO orders (user_id, items, total, payment_method, paid, status, order_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("isdssis", $user_id, $items_list, $total_price, $payment_method, $paid, $status, $order_date);

  if ($stmt->execute()) {
    // Send confirmation email (best-effort)
    $mail = new PHPMailer(true);
    try {
      $mail->isSMTP();
      $mail->Host = 'smtp.gmail.com';
      $mail->SMTPAuth = true;
      $mail->Username = 'ebook.systems3@gmail.com';
      $mail->Password = 'jonn tvoy ldxu rxcv'; // <-- keep secure in env in real app
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port = 587;

      $mail->setFrom('ebook.systems3@gmail.com', 'EBook Store');
      $mail->addAddress($email, $name);

      $mail->isHTML(true);
      $mail->Subject = '📚 Order Confirmation - EBook Store';

      $email_items = '';
      foreach ($cart as $item) {
        $subtotal = ($item['price'] * $item['quantity']) + ($item['shipping'] ?? 0);
        $email_items .= "<li>" . htmlspecialchars($item['title']) . " (Qty: {$item['quantity']}) - Rs. " . number_format($subtotal) . "</li>";
      }

      $mail->Body = "
        <h3>Thank you for your order, " . htmlspecialchars($name) . "!</h3>
        <p>Here are your order details:</p>
        <ul>$email_items</ul>
        <p><strong>Total:</strong> Rs. " . number_format($total_price) . "</p>
        <p>Payment Method: " . htmlspecialchars($payment_method) . "</p>
        <p>Status: " . htmlspecialchars($status) . "</p>
        <p>We will process your order soon. 📦</p>
      ";

      $mail->send();
      $msg = "✅ Order placed successfully! Confirmation sent to <strong>" . htmlspecialchars($email) . "</strong>.";
    } catch (Exception $e) {
      $msg = "✅ Order placed successfully! (Email failed: " . htmlspecialchars($mail->ErrorInfo) . ")";
    }

    // Clear cart after successful order
    unset($_SESSION['cart']);
  } else {
    $msg = "❌ Failed to place order. Error: " . $stmt->error;
  }

  $_SESSION['message'] = $msg;
  header("Location: cart.php");
  exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Checkout - EBook</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0e6d2;
      color: #5c4033;
      font-family: 'Georgia', serif;
    }
    .checkout-container {
      max-width: 900px;
      margin: 50px auto;
      background-color: #fffdf7;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }
    h2 { text-align:center; margin-bottom:20px; }

    .order-summary {
      background-color: #f9f5ec;
      border: 1px solid #d4af37;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .form-control, .form-select { border-radius:8px; margin-bottom:12px; }

    .btn-dark {
      background-color: #5c4033;
      color: #fff;
      border: none;
      padding: 12px 18px;
      width:100%;
      border-radius:8px;
    }
    .btn-dark:hover { background-color:#a0522d; }

    /* Logos row for online options */
    .payment-logos {
      display: flex;
      gap: 12px;
      align-items: center;
      margin-top: 8px;
      margin-bottom: 6px;
    }
    .payment-logos .logo {
      display:flex;
      align-items:center;
      justify-content:center;
      width:46px;
      height:28px;
      border-radius:6px;
      background:#fff;
      border:1px solid #e6d7be;
      box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }
    .payment-logos .logo i { font-size:20px; color:#3d2b1f; }
    .payment-logos .logo img { max-width:38px; max-height:22px; display:block; }

    /* card fields box */
    #online-fields {
      display:none;
      margin-top:12px;
      padding:12px;
      border-radius:8px;
      border:1px solid #d4af37;
      background:#faf6ee;
    }

    .muted-note { font-size:0.9rem; color:#6f4e37; margin-top:8px; }
  </style>
</head>
<body>

<div class="container checkout-container">
  <h2>Checkout</h2>

  <?php if (!empty($cart)): ?>
    <div class="order-summary">
      <h5 class="mb-3">Order Summary</h5>
      <ul class="list-group mb-2">
        <?php
          $total = 0;
          foreach ($cart as $item):
            $price = $item['price'];
            $qty = $item['quantity'];
            $shipping = $item['shipping'] ?? 0;
            $subtotal = ($price * $qty) + $shipping;
            $total += $subtotal;
        ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <?= htmlspecialchars($item['title']) ?> (x<?= $qty ?>)
            <span>Rs. <?= number_format($subtotal) ?><br><small class="text-muted">Includes Shipping: Rs. <?= number_format($shipping) ?></small></span>
          </li>
        <?php endforeach; ?>
        <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
          Total
          <span>Rs. <?= number_format($total) ?></span>
        </li>
      </ul>
    </div>
  <?php else: ?>
    <div class="alert alert-info">Your cart is empty.</div>
  <?php endif; ?>

  <form method="POST" action="">
    <div class="row g-2">
      <div class="col-md-6">
        <label class="form-label" for="name">Full Name</label>
        <input id="name" name="name" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="email">Email Address</label>
        <input id="email" name="email" type="email" class="form-control" required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label" for="address">Shipping Address</label>
      <textarea id="address" name="address" class="form-control" rows="3" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Payment Method</label>
      <select id="payment_method" name="payment_method" class="form-select" required>
        <option value="">-- Select Payment Method --</option>
        <option value="COD">Cash on Delivery (COD)</option>
        <option value="Online Payment">Online Payment</option>
      </select>

      <!-- Logos displayed next to online payment selection -->
      <div id="payment-logos" class="payment-logos" aria-hidden="true">
        <div class="logo" title="Visa"><i class="fab fa-cc-visa"></i></div>
        <div class="logo" title="Mastercard"><i class="fab fa-cc-mastercard"></i></div>
        <div class="logo" title="PayPal"><i class="fab fa-cc-paypal"></i></div>
        <!-- Simple inline SVG as placeholder for NayaPay (or use your own img) -->
        <div class="logo" title="NayaPay">
          <svg width="34" height="20" viewBox="0 0 34 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="34" height="20" rx="4" fill="#6f4e37"/>
            <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#fff" font-size="9" font-family="Arial">NP</text>
          </svg>
        </div>
      </div>
    </div>

    <!-- Online card fields (show only when Online Payment) -->
    <div id="online-fields" aria-hidden="true">
      <div class="mb-2"><strong>Enter Card Details (Test)</strong></div>
      <div class="mb-2">
        <input type="text" name="card_number" class="form-control" placeholder="Card Number (16 digits)">
      </div>
      <div class="row g-2">
        <div class="col-md-6">
          <input type="text" name="expiry" class="form-control" placeholder="MM/YY">
        </div>
        <div class="col-md-6">
          <input type="text" name="cvv" class="form-control" placeholder="CVV">
        </div>
      </div>
      <div class="muted-note">💡 Use test card <strong>4111111111111111</strong> and CVV <strong>123</strong> for dummy payment.</div>
    </div>

    <div class="mt-3">
      <button class="btn btn-dark" type="submit">Place Order</button>
    </div>
  </form>
</div>

<script>
  (function(){
    const pm = document.getElementById('payment_method');
    const onlineFields = document.getElementById('online-fields');
    const logos = document.getElementById('payment-logos');

    function updateUI() {
      if (pm.value === 'Online Payment') {
        onlineFields.style.display = 'block';
        logos.style.opacity = '1';
        logos.setAttribute('aria-hidden', 'false');
      } else {
        onlineFields.style.display = 'none';
        logos.style.opacity = '0.45';
        logos.setAttribute('aria-hidden', 'true');
      }
    }

    pm.addEventListener('change', updateUI);
    document.addEventListener('DOMContentLoaded', updateUI);
  })();
</script>

</body>
</html>
