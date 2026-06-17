<?php
session_start();
include 'db_config.php';

$error = '';

// Save redirect path
if (isset($_GET['redirect'])) {
    $_SESSION['redirect_to'] = $_GET['redirect'];
}

// Set fallback redirect
$redirect = $_SESSION['redirect_to'] ?? 'user_dashboard.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM accounts WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        if ($password === $row['password']) {
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_name']  = $row['name'] ?? 'User';
            $_SESSION['role_id']    = $row['role_id'];
            $_SESSION['user_id']    = $row['id'];

            unset($_SESSION['redirect_to']);

            if ($row['role_id'] == 1) {
                header("Location: admin/dashboard.php");
                exit();
            } elseif ($row['role_id'] == 2) {
                if (strpos($redirect, 'login.php') !== false || empty($redirect)) {
                    $redirect = 'user_dashboard.php';
                }
                header("Location: " . $redirect);
                exit();
            } else {
                $error = "❌ Invalid role ID!";
            }
        } else {
            $error = "❌ Incorrect password!";
        }
    } else {
        $error = "❌ Email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login - EBook</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
 <style>
  body {
      background-color:#f5e8d0; /* ✅ Full cream background */
      color:#5c4033;
      font-family:'Georgia', serif;
  }

  /* Navbar */
  .navbar {
      background-color:#3d2b1f;
      padding:14px 30px;
  }
  .navbar-brand {font-size:28px;color:#d4af37;}
  .navbar-brand span {color:#fff;}
  .nav-link {color:#f5deb3 !important;padding:0.5rem 1rem;transition:0.3s;}
  .nav-link:hover {background-color:#6f4e37;border-radius:5px;}
  .cart-btn {
      width:40px;height:40px;border-radius:50%;
      background-color:#deb887;color:#6f4e37;font-size:18px;
      display:flex;justify-content:center;align-items:center;text-decoration:none;
  }

  /* Login Form */
  .login-wrapper {
      min-height:80vh;
      display:flex;
      justify-content:center;
      align-items:center;
      padding:60px 0;
  }
  .login-card {
      background-color:#f8f1e4; /* ✅ Cream card */
      padding:40px;
      border-radius:12px;
      box-shadow:0 10px 25px rgba(0,0,0,0.08);
      max-width:400px;width:100%;
  }
  h2 {text-align:center;margin-bottom:20px;color:#3d2b1f;}
  input {
      width:100%;padding:12px;margin-bottom:15px;
      border-radius:8px;border:1px solid #8b5e3c;
      background-color:#fefaf3;
  }
  button {
      width:100%;padding:12px;
      background:linear-gradient(135deg, #d2b48c, #c19a6b);
      color:white;border:none;border-radius:8px;
      font-weight:bold;cursor:pointer;font-size:16px;
      transition:0.3s;
  }
  button:hover {
      background:linear-gradient(135deg, #c19a6b, #a67c52);
      box-shadow:0 4px 12px rgba(0,0,0,0.2);
  }
  .error {
      background-color:#ffe6e6;color:#cc0000;
      padding:10px;margin-bottom:15px;
      border-radius:5px;font-size:14px;text-align:center;
  }
  .login-link {text-align:center;font-size:14px;margin-top:10px;}
  .login-link a {color:#a0522d;text-decoration:none;}
  .login-link a:hover {text-decoration:underline;}

  /* Footer */
  .footer {background-color:#3e2723;color:#deb887;padding:40px 0;}
  .footer a {color:#deb887;text-decoration:none;}
  .footer a:hover {text-decoration:underline;}
  .social-icons a {font-size:20px;margin-right:15px;color:#deb887;}
  .social-icons a:hover {color:#fff;}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <!-- Brand -->
    <a class="navbar-brand" href="index.php">📚 <span>E</span>BOOK</a>

 <!-- Toggle + Cart Wrapper -->
<div class="d-flex align-items-center d-lg-none">
  <!-- Toggle Button -->
  <button class="navbar-toggler p-2 m-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
    aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <!-- Cart Button (round with small gap) -->
  <a href="cart.php"
    class="d-inline-flex justify-content-center align-items-center position-relative ms-1"
    style="width: 40px; height: 40px; border-radius: 50%; background-color: #deb887; color: #6f4e37; font-size: 18px; text-decoration: none;">
    <i class="fas fa-shopping-cart"></i>
    <span id="cart-count" class="cart-count-badge"
      style="<?= isset($_SESSION['cart']) && count($_SESSION['cart']) ? '' : 'display:none;' ?>">
      <?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : '' ?>
    </span>
  </a>
</div>

    <!-- Collapsible Nav Links -->
    <div class="collapse navbar-collapse" id="navbarMenu">
      <div class="d-flex align-items-center gap-3 ms-auto flex-lg-row flex-column">
        <a class="nav-link" href="index.php">Home</a>
        <a class="nav-link" href="about.php">About</a>
        <a class="nav-link" href="books.php">Books</a>
        <a class="nav-link" href="competitions.php">Competitions</a>
        <a class="nav-link" href="contact.php">Contact</a>

        <?php if (isset($_SESSION['user_id'])): ?>
          <a class="nav-link text-light" href="user_dashboard.php">Dashboard</a>
          <a class="nav-link text-light" href="logout.php">Logout</a>
        <?php else: ?>
          <a class="nav-link text-light" href="login.php">Login</a>
        <?php endif; ?>

        <!-- Cart (Desktop only, after Logout/Login) -->
        <a href="cart.php"
          class="d-inline-flex justify-content-center align-items-center position-relative d-none d-lg-flex"
          style="width: 40px; height: 40px; border-radius: 50%; background-color: #deb887; color: #6f4e37; font-size: 18px; text-decoration: none;">
          <i class="fas fa-shopping-cart"></i>
          <span id="cart-count" class="cart-count-badge"
            style="<?= isset($_SESSION['cart']) && count($_SESSION['cart']) ? '' : 'display:none;' ?>">
            <?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : '' ?>
          </span>
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- ✅ LOGIN FORM -->
<div class="login-wrapper">
  <form method="POST" action="" class="login-card">
    <h2>Login Here</h2>

    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <input type="email" name="email" placeholder="Email" required />
    <input type="password" name="password" placeholder="Password" required />
    <input type="hidden" name="redirect" value="<?= htmlspecialchars($_GET['redirect'] ?? 'user_dashboard.php') ?>">
    <button type="submit">Login</button>

    <div class="login-link">
      Don't have an account? <a href="register.php">Register here</a>
    </div>
  </form>
</div>

<!-- ✅ FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <h5>About EBook</h5>
        <p>EBook is your gateway to knowledge. Explore a wide collection of digital books and competitions.</p>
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
        <div class="social-icons">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>
    <hr />
    <div class="text-center">
      <small>&copy; 2025 EBook. All rights reserved.</small>
    </div>
  </div>
</footer>
<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
