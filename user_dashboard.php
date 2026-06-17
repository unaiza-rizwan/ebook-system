<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard - EBook</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      background-color: #f5deb3;
      font-family: 'Georgia', serif;
      color: #3d2b1f;
    }

    .dashboard-container {
      max-width: 1100px;
      margin: 60px auto;
      background-color:  #fff5e1;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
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

    h2 {
      text-align: center;
      margin-bottom: 40px;
      color: #3d2b1f;
    }

    .card {
      border: 1px solid #d4af37;
      background-color: #fefaf3;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }

    .card-title {
      color: #3d2b1f;
    }

    .btn-brown {
      background-color: #3d2b1f;
      color: #f5deb3;
      border: none;
    }

    .btn-brown:hover {
      background-color: #5a3a29;
      color: #fff;
    }

    .logout-btn {
      position: absolute;
      top: 20px;
      right: 30px;
    }

    
  .footer {
    background-color: #3e2723; /* Dark brown */
    color: #deb887; /* Light brown */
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
      margin-right: 12px;
      color: #f5deb3;
      font-size: 18px;
    }
    .social-icons a:hover {
      color: #d4af37;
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

    <!-- 🛒 Cart Icon -->
    <div>
  <a href="cart.php"
     class="d-inline-flex justify-content-center align-items-center"
     style="
       width: 40px;
       height: 40px;
       border-radius: 50%;
       background-color: #deb887;
       color: #6f4e37;
       font-size: 18px;
       text-decoration: none;
       transition: background-color 0.3s ease;
       }">

    <i class="fas fa-shopping-cart"></i>
  </a>
</div>
    <a href="logout.php" class="btn btn-danger btn-sm logout-btn">Logout</a>
  </div>
</nav>

<!-- 📋 Dashboard Cards -->
<div class="container dashboard-container">
  <h2>👋 Welcome to Your Dashboard</h2>
  <div class="row g-4">

    <!-- Orders -->
    <div class="col-md-6 col-lg-4">
      <div class="card p-4 h-100">
        <div class="text-center mb-3">
          <i class="fas fa-box fa-2x text-warning"></i>
        </div>
        <h5 class="card-title text-center">My Orders</h5>
        <p class="text-center">Check all your book orders and download PDFs after payment.</p>
        <a href="view_orders.php" class="btn btn-brown w-100">View Orders</a>
      </div>
    </div>

    <!-- Competitions -->
    <div class="col-md-6 col-lg-4">
      <div class="card p-4 h-100">
        <div class="text-center mb-3">
          <i class="fas fa-trophy fa-2x text-warning"></i>
        </div>
        <h5 class="card-title text-center">Competitions</h5>
        <p class="text-center">Join exciting essay competitions and view past winners.</p>
        <a href="competitions.php" class="btn btn-brown w-100">Explore Competitions</a>
      </div>
    </div>

    <!--Explore Books -->
    <div class="col-md-6 col-lg-4">
  <div class="card p-4 h-100">
    <div class="text-center mb-3">
      <i class="fas fa-book-open fa-2x text-warning"></i>
    </div>
    <h5 class="card-title text-center">Explore Books</h5>
    <p class="text-center">Browse our digital library of comics, novels, history & more.</p>
    <a href="books.php" class="btn btn-brown w-100">Browse Books</a>
  </div>
</div>

  </div>
</div>

<!-- Footer HTML -->
<footer class="footer">
  <div class="container">
    <div class="row">

      <!-- Description Section -->
      <div class="col-md-4">
        <h5>About EBook</h5>
        <p>
          EBook is your gateway to knowledge. Read from a rich collection of digital books,
          join competitions, and become part of a vibrant community of readers.
        </p>
      </div>

      <!-- Quick Links Section -->
      <div class="col-md-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php">Home</a></li>
          <li><a href="books.php">Browse Books</a></li>
          <li><a href="competitions.php">Competitions</a></li>
          <li><a href="login.php">Login</a></li>
          <li><a href="contact.php">contact</a></li>
        </ul>
      </div>

   <!-- Contact Section -->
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
