<?php
include 'db_config.php';

// Fetch all dealers
$dealers = [];
$result = mysqli_query($conn, "SELECT name, location, contact FROM dealers");
if ($result && mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    $dealers[] = $row;
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="import" href="import 'package:google_fonts/google_fonts.dart';">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <title>EBOOK Navbar</title>
    <style>
       
        body {
             margin: 0;
            color:#5c4033;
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
     .contact-section {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      padding: 60px 10%;
      background-color: #f9f1e9;
      color: #5c4033; /* Dark brown */
      flex-wrap: wrap;
    }

    .contact-left {
      flex: 1;
      padding-right: 40px;
      padding-top: 12%;
    }

    .contact-left h1 {
      font-size: 40px;
      margin-bottom: 15px;
      font-weight:bold;
    }

    .contact-left p {
      font-size: 16px;
      line-height: 1.6;
    }

    .contact-right {
      flex: 1;
      background: #d2b48c ;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .contact-right form {
      display: flex;
      flex-direction: column;
    }

    .contact-right input,
    .contact-right textarea {
      margin-bottom: 15px;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .contact-right button {
      background-color: #5c4033;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .contact-right button:hover {
      background-color: #8b5e3c;
    }

    @media (max-width: 768px) {
      .contact-section {
        flex-direction: column;
        padding: 30px 20px;
      }

      .contact-left,
      .contact-right {
        padding: 0;
        margin-bottom: 30px;
      }
    }

    .contact-info-section {
      padding: 60px 10%;
      background-color: #f9f1e9;
    }

    .contact-info-section h2 {
      text-align: center;
      font-size: 32px;
      margin-bottom: 30px;
    }

    .info-box {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 40px;
      margin-bottom: 40px;
    }

    .info-item {
      flex: 1;
      min-width: 250px;
      background-color: #d2b48c ;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .info-item p {
      font-size: 16px;
      margin: 10px 0 0;
    }

    .info-item span {
      font-size: 24px;
      margin-right: 10px;
    }

    .dealers {
      background-color: #d2b48c ;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .dealers h3 {
      margin-bottom: 20px;
      font-size: 24px;
      color: #5c4033;
    }

    .dealer {
      margin-bottom: 15px;
    }

    .dealer strong {
      display: block;
      font-size: 16px;
    }

    .dealer span {
      color: #333;
      font-size: 14px;
    }

    @media (max-width: 768px) {
      .info-box {
        flex-direction: column;
      }
    }

    .faq-section {
      max-width: 900px;
      margin: 60px auto;
      padding: 20px;
      color: #d2b48c;
          background-color: #4b2e23;
    }

    .faq-section h2 {
      text-align: center;
      font-size: 32px;
      margin-bottom: 30px;
      color: #d2b48c;
    }

    .faq {
      border-bottom: 1px solid #d2b48c;
      padding: 15px 0;
      cursor: pointer;
      position: relative;
    }

    .faq h4 {
      margin: 0;
      font-size: 18px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .faq .answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
      font-size: 16px;
      margin-top: 10px;
      color: #d2b48c;
      background-color: #4b2e23;
    }

    .faq.open .answer {
      max-height: 300px;
    }

    .indicator {
      font-size: 24px;
      color: #5c4033;
    }

    .footer {
    background-color: #3e2723; Dark brown
    color: #deb887; /* Light brown */
    padding: 40px 0;
  }

  .footer a {
    color: #deb887;
    text-decoration: none;
  }

  .footer a:hover {
    text-decoration: underline;
    color:#deb887;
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
   <!-- ✅ Fully Inline Static Navbar -->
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

  <section class="contact-info-section">
    <h2>📞 Contact Information</h2>
    <div class="info-box">
      <div class="info-item">
        <span>📞</span>
        <p>+92 32145 67890</p>
          <span>📍</span>
        <p>Main Book Market, Karachi, Pakistan</p>
         <span>📧</span>
        <p>ebook.systems3@gmail.com</p>
      </div>
    
 <div class="info-box">
<div class="info-item">
  <div>
<h2>Our Local Dealers</h2>
 <strong style= "text-align:center;">You can also purchase our books from these authorized dealers:</strong>
 </div>
 <br>
<?php if (count($dealers) > 0): ?>
  <?php foreach ($dealers as $dealer): ?>
    <div class="dealer">
      <strong><?= htmlspecialchars($dealer['name']) ?></strong>
      <span><?= htmlspecialchars($dealer['location']) ?><?= $dealer['contact'] ? ' | 📞 ' . htmlspecialchars($dealer['contact']) : '' ?></span>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <p>No dealers available right now.</p>
<?php endif; ?>


    </div>
  </section>

  <section class="faq-section">
    <h2>❓ Frequently Asked Questions</h2>

    <div class="faq">
      <h4>1. What types of books are available?<span class="indicator">➕</span></h4>
      <div class="answer">We offer a wide range including comics, novels, history, and general knowledge books.</div>
    </div>

    <div class="faq">
      <h4>2. How do I purchase a book?<span class="indicator">➕</span></h4>
      <div class="answer">Click on the book you want and use the "Add to Cart" button to proceed.</div>
    </div>

    <div class="faq">
      <h4>3. Are PDF formats available?<span class="indicator">➕</span></h4>
      <div class="answer">Yes, most books are available in PDF format along with hard copies.</div>
    </div>

    <div class="faq">
      <h4>4. Can I participate in writing competitions?<span class="indicator">➕</span></h4>
      <div class="answer">Yes! We host essay and story writing competitions regularly.</div>
    </div>

    <div class="faq">
      <h4>5. Is there a delivery option?<span class="indicator">➕</span></h4>
      <div class="answer">Yes, we provide home delivery for hard copy orders across Pakistan.</div>
    </div>

    <div class="faq">
      <h4>6. How do I track my order?<span class="indicator">➕</span></h4>
      <div class="answer">You can track your order through the dashboard in your user profile.</div>
    </div>

    <div class="faq">
      <h4>7. Are there any discounts?<span class="indicator">➕</span></h4>
      <div class="answer">Yes, check the "Our Offers" section for current promotions.</div>
    </div>

    <div class="faq">
      <h4>8. How can I contact customer support?<span class="indicator">➕</span></h4>
      <div class="answer">You can reach us via email or the contact form on our "Contact Us" page.</div>
    </div>

    <div class="faq">
      <h4>9. Can I suggest a book to add?<span class="indicator">➕</span></h4>
      <div class="answer">Yes, we welcome suggestions! Use the "Suggest a Book" link in your profile.</div>
    </div>

    <div class="faq">
      <h4>10. Do I need to sign up to buy books?<span class="indicator">➕</span></h4>
      <div class="answer">Yes, registration is required to place an order and access downloads.</div>
    </div>
  </section>

  <script>
    const faqs = document.querySelectorAll('.faq');
    faqs.forEach(faq => {
      faq.addEventListener('click', () => {
        faq.classList.toggle('open');
        const icon = faq.querySelector('.indicator');
        icon.textContent = faq.classList.contains('open') ? '➖' : '➕';
      });
    });
  </script>



  
  <!-- Footer HTML -->
<footer class="footer">
  <div class="container" style="color:#deb887;">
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
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>

   <!-- Contact Section -->
      <div class="col-md-4">
        <h5>Contact Us</h5>
        <p>Email: ebook.systems3@gmail.com</p>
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

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
      

</body>
</html>
