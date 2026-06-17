<?php
session_start();
include 'db_config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM accounts WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "❌ Email is already registered.";
    } else {
        $query = "INSERT INTO accounts (name, email, password, role_id) VALUES ('$name', '$email', '$password', 2)";
        if (mysqli_query($conn, $query)) {
            $success = "✅ Account created successfully. Please login.";
            header("Refresh:2; url=login.php");
        } else {
            $error = "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EBOOK | Join</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f0e6d2;
      color: #5c4033;
      font-family: 'Georgia', serif;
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
      color: #ffffffff;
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
    .cart-btn {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: #deb887;
      color: #6f4e37;
      font-size: 18px;
      display: flex;
      justify-content: center;
      align-items: center;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }
    .join-section {
      padding: 60px 0;
      background-color: #deb887;
    }
    .join-container {
      max-width: 700px;
      margin: auto;
      background-color: #f5deb3;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      text-align: center;
    }
    .join-container h1 {
      font-size: 36px;
      margin-bottom: 20px;
      font-weight: bold;
    }
    .join-container p {
      font-size: 16px;
      margin-bottom: 30px;
    }
    .form-container input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }
    .submit-btn {
      background-color: #5c4033;
      color: white;
      border: none;
      padding: 12px;
      width: 100%;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
    }
    .submit-btn:hover {
      background-color: #a0522d;
    }
    .social-buttons button {
      width: 100%;
      margin-top: 10px;
      padding: 10px;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      color: #deb887;
      background-color: #3e2723;
    }
    .footer {
      background-color: #3e2723;
      color: #deb887;
      padding: 40px 0;
      margin-top: 60px;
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
    }
    .social-icons a:hover {
      color: #fff;
    }

     .login-link {
      text-align: center;
      font-size: 14px;
      margin-top: 10px;
    }
    .login-link a {
      color: #d8bb6ad8;
      text-decoration: none;
    }
    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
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


  <!-- Join Section -->
  <section class="join-section">
    <div class="join-container">
      <h1>Join EBOOK HUB</h1>
      <p>Sign up to access exclusive books, participate in competitions, and connect with readers worldwide.</p>
      <form class="form-container" method="POST" action="">
        <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
         <?php endif; ?>
         <input type="text" name="name" placeholder="Full Name" required />
        <input type="email" name="email" placeholder="Email Address" required />
       <input type="password" name="password" placeholder="Password" required />
        <button type="submit" class="submit-btn">Create Account</button>
      </form>

       <div class="login-link">
      Already have an account? <a href="login.php">Login here</a>
    </div>

  </section>

  <!-- Footer -->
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
          <p>Email: ebook.systems3@gmail.com</p>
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
</body>
</html>
