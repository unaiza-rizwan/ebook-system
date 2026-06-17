<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us | EBook</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
   body {
      margin: 0;
      color: #5c4033;
      background-color: #f0e6d2;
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
      transition: 0.3s;
    }
    .nav-link:hover {
      background-color: #6f4e37;
      border-radius: 5px;
    }

    .about-intro {
      max-width: 1000px;
      margin: 60px auto;
      padding: 30px;
      background-color: #fff5e1; /* cream beige */
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .about-intro h1 {
      font-family: 'Playfair Display', serif;
      font-size: 42px;
      color: #4a3b24;
      margin-bottom: 20px;
    }

    .section-heading {
      text-align: center;
      position: relative;
      margin: 60px 0 30px;
    }
    .section-heading::before,
    .section-heading::after {
      content: "";
      position: absolute;
      top: 50%;
      width: 30%;
      height: 1px;
      background-color: #a87a50;
    }
    .section-heading::before { left: 0; }
    .section-heading::after { right: 0; }
    .section-heading h1 {
      font-family: 'Playfair Display', serif;
      background-color: #f6e6c9; /* warm cream highlight */
      display: inline-block;
      padding: 0 20px;
      font-weight: bold;
      border-radius: 6px;
    }

    .values-container, .offers-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      max-width: 1200px;
      margin: auto;
    }

    .value-box, .offer-card {
      background-color: #fdf6ec;  /* cream */
      border-radius: 12px;
      padding: 30px;
      width: 260px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .value-box:hover, .offer-card:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 14px rgba(0,0,0,0.15);
    }
    .value-box h3, .offer-card h3 {
      color: #5c4033;
      font-size: 20px;
      margin-bottom: 10px;
    }
    .value-box p, .offer-card p {
      font-size: 14px;
      color: #333;
    }

    .mission-section {
      background-color: #f8efe0; /* beige tone */
      padding: 60px 20px;
    }
    .mission-section .row { align-items: center; }
    .mission-text h1 {
      font-size: 34px;
      font-family: 'Playfair Display', serif;
      color: #5c4033;
      font-weight: bold;
    }
    .mission-text p {
      font-size: 16px;
      line-height: 1.6;
    }

    .offers-section {
      background-color: #f6ebd5;
      padding: 50px 20px;
    }
    .offers-section h2 {
      font-size: 30px;
      color: #5c4033;
      font-family: 'Playfair Display', serif;
      margin-bottom: 30px;
      text-align: center;
    }

    .emoji {
      font-size: 36px;
      margin-bottom: 10px;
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

  <!-- Intro Section -->
  <section class="about-intro">
    <h1>About Us</h1>
    <p>
      EBook Hub was founded with a simple yet powerful vision: to create a digital space where literature thrives.
      We believe that books have the power to transform lives, spark imagination, and connect people across the globe.
      <br><br>
      As a premier digital publisher, we offer an extensive collection of books across various genres – from captivating novels and informative non-fiction to educational materials and creative journals.
      <br><br>
      What sets us apart is our commitment to nurturing creativity through writing competitions and community engagement. We're not just selling books; we're building a literary ecosystem.
    </p>
  </section>

  <!-- Our Core Values -->
  <div class="section-heading"><h1>Our Core Values</h1></div>
  <div class="values-container mb-5">
    <div class="value-box">
      <h3>✅ Quality</h3>
      <p>We ensure the highest standards in our books, content, and user experience.</p>
    </div>
    <div class="value-box">
      <h3>👥 Community</h3>
      <p>We build connections through shared reading experiences and author engagement.</p>
    </div>
    <div class="value-box">
      <h3>🌐 Accessibility</h3>
      <p>Books for everyone — available in digital and print formats for all readers.</p>
    </div>
    <div class="value-box">
      <h3>💡 Innovation</h3>
      <p>We embrace technology to bring creative solutions and smarter reading.</p>
    </div>
  </div>

  <!-- Our Mission -->
  <section class="mission-section">
    <div class="container">
      <div class="row">
        <div class="col-md-6 mission-text">
          <h1>Our Mission</h1>
          <p>
            Our mission is to inspire and empower minds through access to diverse and meaningful books.
            We aim to create a platform where readers and writers from all walks of life can come together,
            share knowledge, foster creativity, and build a passionate reading community.
          </p>
        </div>
        <div class="col-md-6 mission-image">
          <img src="https://demo.templatesjungle.com/booksaw/images/post-img3.jpg" alt="Our Mission" class="img-fluid rounded shadow">
        </div>
      </div>
    </div>
  </section>

  <!-- What We Offer -->
  <div class="section-heading"><h1>What We Offer</h1></div>
  <div class="offers-section">
    <div class="offers-container">
      <div class="offer-card">
        <div class="emoji">📚</div>
        <h3>Diverse Book Collection</h3>
        <p>Explore a wide variety of genres, authors, and languages all in one place.</p>
      </div>
      <div class="offer-card">
        <div class="emoji">✍️</div>
        <h3>Writing Competition</h3>
        <p>Showcase your creativity and win exciting rewards by joining our contests.</p>
      </div>
      <div class="offer-card">
        <div class="emoji">🤝</div>
        <h3>Community Platform</h3>
        <p>Connect with book lovers, share ideas, and grow together in our vibrant community.</p>
      </div>
    </div>
  </div>

  <!-- Footer -->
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
