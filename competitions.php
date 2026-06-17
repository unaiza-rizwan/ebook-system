<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
include 'db_config.php';

// Fetch dynamic essay topic
$topic_title = 'Essay Writing';
$stmt = $conn->prepare("SELECT id, title FROM essay_topics ORDER BY id DESC LIMIT 1");

$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
  $row = $res->fetch_assoc();
  $topic_id = $row['id'];
  $topic_title = $row['title'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Competitions - EBOOK</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />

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
      color: #fff;
    }
    .nav-link {
      color: #f5deb3 !important;
      padding: 0.5rem 1rem;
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
    }
    .center {
      text-align: center;
      padding: 50px 20px;
    }
    .comp-section {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: center;
      padding: 40px;
      background-color: #deb887;
    }
    .comp-card {
  background-color: #fff8dc; /* Cream type */
  color: #3e2723;
  padding: 25px;
  border-radius: 15px;
  width: 600px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  text-align: center;
}

    .comp-card pre {
      text-align: left;
      background: #fff8ee;
      padding: 10px;
      border-radius: 10px;
    }
    .start-btn {
      margin-top: 15px;
      padding: 10px 20px;
      background-color: #8b4513;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }
    .upload-form {
      margin-top: 10px;
    }
    .upload-form input[type="file"] {
      margin-bottom: 10px;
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
    }
    .social-icons a:hover {
      color: #fff;
    }
  </style>
</head>
<body>

  <!-- 🔗 Navbar -->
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

  <!-- 🏆 Competition Intro -->
  <div class="center">
    <h1>Our Competitions</h1>
    <p>We organize exciting and educational competitions that promote reading, creativity, and knowledge for all age groups.</p>
  </div>

  <!-- 🎯 Competitions -->
  <div class="comp-section">

    <!-- 📖 Story Writing -->
    <div class="comp-card">
      <h2>Story Writing Competition</h2>
      <p>Duration: 7 days</p>
      <pre>• Max 5,000 words
• Original content only
• Submit within 7 days
• English only
• One entry per participant</pre>
      <h4>Prize: $500 + Publication</h4>

      <?php if (isset($_SESSION['upload_msg'])): ?>
        <div class="alert alert-info"><?= $_SESSION['upload_msg']; unset($_SESSION['upload_msg']); ?></div>
      <?php endif; ?>

      <form class="upload-form" method="POST" action="submit_entry.php" enctype="multipart/form-data">
        <input type="file" name="story_pdf" accept="application/pdf" required />
        <a href="competitions.php"><button type="submit" class="start-btn">Upload Story</button></a>
      </form>
    </div>

    <!-- 📝 Essay Writing -->
    <div class="comp-card">
      <h2>Essay Writing Competition</h2>
      <p>Duration: 3 hours</p>
      <pre>• 1,000-1,500 words
• Topic given at start
• No external resources
• Timer starts on begin</pre>
      <h4>Prize: Educational Books</h4>
      <p><strong>Topic:</strong> <?= htmlspecialchars($topic_title) ?></p>
      <a href="essay_timer_submit.php?topic_id=<?= $topic_id ?>" class="start-btn">Start Essay Timer</a>
    </div>

  </div>

  <!-- 📚 Footer -->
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
            <li><a href="logout.php">Logout</a></li>
            <li><a href="contact.php">Contact</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <h5>Contact Us</h5>
          <p>Email: ebook.systems3@gmail.com</p>
          <p>Phone: +92 32145 67890</p>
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
