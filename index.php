<?php
session_start();
include 'db_config.php';

// Display session message (like "Book added to cart")
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

// Cart count for badge
$cartCount = 0;
if (isset($_SESSION['cart'])) {
  foreach ($_SESSION['cart'] as $item) {
    $cartCount += $item['quantity'];
  }
}

// 🧠 Fetch only featured books
$books = [];
$result = mysqli_query($conn, "SELECT * FROM books WHERE is_featured = 1 ORDER BY id DESC");
if ($result && mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    $books[] = $row;
  }
}

// Fetch winners with user and topic info
$winner_query = "
  SELECT w.*, a.name AS user_name, t.title AS topic_title
  FROM winners w
  JOIN accounts a ON w.user_id = a.id
  JOIN essay_topics t ON w.competition_id = t.id
  ORDER BY w.id DESC
  LIMIT 5
";

$winner_result = mysqli_query($conn, $winner_query);

if (!$winner_result) {
  die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EBOOK - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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

    .navbar-toggler {
    border: 2px solid #fffdd0; /* cream border */
    background-color: inherit; /* navbar background */
  }

  .navbar-toggler-icon {
    background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30'")
    xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='%23fffdd0' stroke-width='2'
    stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E');
  }

    .dropdown {
      position: relative;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #fff5e1;
      min-width: 200px;
      box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
      z-index: 1;
    }

    .dropdown-content a {
      color: #5c4033;
      padding: 12px 16px;
      display: block;
    }

    .dropdown-content a:hover {
      background-color: #f5deb3;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    .icon {
    
      font-size: 12px;
    }

    .search-cart {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .search-cart input[type="text"] {
      padding: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .cart {
      font-size: 20px;
      cursor: pointer;
      color: #f5deb3;
    }

    /* Responsive Styles */
    @media screen and (max-width: 768px) {
      .nav-toggle {
        display: block;
      }

      .nav-links {
        display: none;
        width: 100%;
        flex-direction: column;
        margin-top: 10px;
      }

      .navbar.active .nav-links {
        display: flex;
      }

      .dropdown-content {
        position: static;
        box-shadow: none;
        background-color: #f0e6d2;
        padding-left: 20px;
      }

      .dropdown:hover .dropdown-content {
        display: block;
      }

      .search-cart {
        width: 100%;
        margin-top: 10px;
      }
    }

        
        .carousel-item {
      padding: 50px 5%;
      background-color:  #f5deb3 ;
    }

    .carousel-text {
      display: flex;
      flex-direction: column;
      justify-content: center;
      height: 100%;
    }

    .carousel-text h2 {
      color: #6f4e37;
      font-weight: bold;
    }

    .carousel-text p {
      font-size: 18px;
      color: #333;
    }

    .carousel-img {
      width: 100%;
      max-width: 100%;
      height: auto;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    .carousel-control-prev-icon,
.carousel-control-next-icon {
  width: 25px;
  height: 25px;
}

.carousel-control-prev,
.carousel-control-next {
  width: 40px;
}

    @media (max-width: 768px) {
      .carousel-item {
        text-align: center;
      }

      .carousel-text {
        align-items: center;
        margin-bottom: 20px;
      }

      .carousel-text h1 {
        font-size: 40px;
      }

      .carousel-text p {
        font-size: 16px;
      }
    }
.custom-btn {
  padding: 10px 18px;
  font-size: 15px;
  font-weight: 600;
  font-family: 'Georgia', serif;
  color: #6f4e37; /* Dark Brown */
  background-color: #fefaf3; /* Soft Cream */
  border: 2px solid #d4af37; /* Gold Border */
  border-radius: 25px;
  cursor: pointer;
  transition: all 0.3s ease;
  margin: 10px 6px;
  display: inline-block;
  white-space: nowrap;
}

.custom-btn:hover {
  background-color: #6f4e37;
  color: #fffdf7;
  border-color: #6f4e37;
  transform: translateY(-2px);
  box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
}


.line-with-text {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 40px auto;
      color: #888; /* Light gray text */
      font-size: 20px;
      font-family: 'Segoe UI', sans-serif;
    }

    .line-with-text::before,
    .line-with-text::after {
      content: '';
      flex: 1;
      border-bottom: 2px solid #d3d3d3; /* Light English line color */
    }

    .line-with-text::before {
      margin-right: 10px;
    }

    .line-with-text::after {
      margin-left: 10px;
    }
.image-card {
    position: relative;
    background-color: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease;
  }

  .image-card img {
    width: 100%;
    height: auto;
    transition: transform 0.3s ease;
    display: block;
  }

  .image-card:hover img {
    transform: scale(1.05);
  }

  .add-to-cart {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0);
    background-color: #6f4e37;
    color: white;
    padding: 10px 16px;
    border-radius: 5px;
    font-weight: bold;
    transition: transform 0.3s ease;
    z-index: 2;
    pointer-events: none;
  }

  .image-card:hover .add-to-cart {
    transform: translate(-50%, -50%) scale(1);
    pointer-events: auto;
  }

  .text {
    text-align: center;
    background-color: #f5deb3;
    padding: 15px 10px;
    color: #6f4e37;
    font-family: 'Georgia', serif;
  }

  .text h4 {
    margin-bottom: 5px;
    font-size: 16px;
  }

  .text p {
    margin: 0;
    font-size: 14px;
  }

  .text h5 {
    margin-top: 10px;
    font-size: 16px;
    font-weight: bold;
  }
    .text {
      text-align: center;
      margin-top: 10px;
      font-size: 16px;
      color: #6f4e37;
      background-color: #f5deb3;
      
    
    }
    .login-btn {
  background-color: #d4af37; /* Gold */
  color: #3d2b1f;             /* Dark brown text */
  padding: 8px 18px;
  font-size: 15px;
  font-family: 'Georgia', serif;
  font-weight: 600;
  border: none;
  border-radius: 30px;
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.login-btn:hover {
  background-color: #3d2b1f; /* Dark brown */
  color: #fffdf7;             /* Cream text */
  box-shadow: 0 6px 16px rgba(0,0,0,0.2);
  transform: translateY(-1px);
}

     hr.custom-line {
      border: none;
      border-top: 3px solid #a0522d; /* Dark brown line */
      margin: 40px auto;
      width: 80%;
      position: relative;
    }

  .comp-section {
  display: grid;
  grid-template-columns: 1fr; /* default mobile */
  gap: 20px;
  padding: 20px;
  justify-items: center;
}

.comp-title {
  grid-column: 1 / -1;
  text-align: center;
  margin-bottom: 20px;
  color: #6f4e37;
}

.comp-card {
  background-color: #fff8dc; /* cream */
  color: #3e2723;
  padding: 25px;
  border-radius: 15px;
  width: 100%;
  max-width: 500px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  text-align: center;
}

.start-btn {
  margin-top: 15px;
  padding: 10px 20px;
  background-color: #8b4513;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

/* Tablet */
@media (min-width: 768px) {
  .comp-section {
    grid-template-columns: repeat(2, 1fr);
  }
}

/* Desktop */
@media (min-width: 1024px) {
  .comp-section {
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
    padding: 40px;
  }
    .book-tilt {
  perspective: 1000px;
  position: relative;
}

.book-cover-wrapper {
  height: 300px;
  background-color: #fefaf3;
  border-radius: 10px 10px 0 0;
  padding: 15px;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: inset 0 0 8px rgba(0, 0, 0, 0.08), 0 4px 12px rgba(0,0,0,0.1);
  transition: transform 0.4s ease, box-shadow 0.3s ease;
  transform-style: preserve-3d;
  position: relative;
  overflow: hidden;
}

.book-tilt:hover .book-cover-wrapper {
  transform: rotateY(4deg) scale(1.02);
  box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}

.book-cover-img {
  max-height: 100%;
  max-width: 100%;
  object-fit: contain;
  border-radius: 5px;
  transition: 0.3s ease;
}

.view-details-btn {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  background-color: #3d2b1f;
  color: #fefaf3;
  padding: 8px 18px;
  font-size: 14px;
  border-radius: 25px;
  text-decoration: none;
  opacity: 0;
  transition: all 0.3s ease;
  z-index: 10;
}

.book-cover-wrapper:hover .view-details-btn {
  opacity: 1;
  transform: translateX(-50%) translateY(0);
}

    .start-btn:hover {
      background-color: #5a2d0c;
    }

    .timer {
      text-align: center;
      font-size: 14px;
      margin-top: 10px;
      color: #3e2723;
    }
    .quote-box {
      text-align: center;
      font-size: 34px;
      font-family: 'Georgia', serif;
      color: #A0522D; /* Light brown text */
      text-decoration: underline;
      text-decoration-color: #5C4033; /* Dark brown underline */
      padding: 40px;
      margin-top:10%;
    }
    .winners-section {
      padding: 50px 30px;
      text-align: center;
      margin-top:10%;
    }

    .winners-section h1 {
      color: #5C4033; /* Dark brown */
      margin-bottom: 40px;
    }

    .winners-container {
      display: flex;
      justify-content: center;
      gap: 180px;
      flex-wrap: wrap;
    }

    .winner-card {
      width: 200px;
      text-align: center;
    }

    .winner-image {
      width: 300px;
      height: 300px;
      border-radius: 50%;
      object-fit: cover;
      border: 5px solid #A0522D; /* Light brown border */
      margin-bottom: 15px;
    }

    .winner-card p {
      color: #5C4033; /* Dark brown */
      font-size: 16px;
      margin: 10px 0;
    }

    .winner-card button {
      padding: 8px 16px;
      background-color: #A0522D; /* Light brown */
      color: white;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .winner-card button:hover {
      background-color: #5C4033; /* Dark brown on hover */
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
   
    .cart-icon {
      position: relative;
      background-color: #deb887;
      color: #6f4e37;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 18px;
      text-decoration: none;
    }
    .cart-badge {
      position: absolute;
      top: -5px;
      right: -5px;
      background-color: red;
      color: white;
      font-size: 12px;
      width: 18px;
      height: 18px;
      display: flex;
      justify-content: center;
      align-items: center;
      border-radius: 50%;
    }
    .popup {
      position: fixed;
      bottom: 30px;
      left: 30px;
      background-color: #3d2b1f;
      color: #fefaf3;
      padding: 15px 20px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
      display: flex;
      align-items: center;
      gap: 20px;
      z-index: 999;
      animation: fadeIn 0.5s ease;
    }
    .popup a {
      background-color: #d4af37;
      color: #3d2b1f;
      padding: 5px 10px;
      border-radius: 6px;
      font-weight: bold;
      text-decoration: none;
    }
    .popup .price {
      font-weight: bold;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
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

   <!-- hero section  -->
     <div id="textImageCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-inner">

    <!-- Slide 1 -->
    <div class="carousel-item active">
      <div class="row align-items-center">
        <div class="col-md-6 carousel-text">
          <h1>Explore Our Digital Library</h1>
          <p>Thousands of books at your fingertips. Read anywhere, anytime with our eBooks platform.</p>
         <div> <a href="books.php"><button type="button" class="custom-btn"> Browse Books</button></a>
                <a href="competitions.php"><button type="button" class="custom-btn"> Join Competitions</button></div></a>
        </div>
        <div class="col-md-6 text-center">
          <img src="https://media.istockphoto.com/id/1345488282/photo/young-woman-using-a-digital-tablet-at-home.jpg?s=612x612&w=0&k=20&c=aIqX2-hC21bH-9_Q2vZnUr3jnWGKCoowZHsWWDPfQaU=" class="carousel-img" alt="Library">
        </div>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <div class="row align-items-center">
        <div class="col-md-6 carousel-text">
          <h1>Join Exciting Competitions</h1>
          <p>Participate in writing contests and quizzes. Showcase your creativity and win prizes!</p>
         <div> <a href="books.php"><button type="button" class="custom-btn"> Browse Books</button></a>
                <a href="competitions.php"><button type="button" class="custom-btn"> Join Competitions</button></div></a>
        </div>
        <div class="col-md-6 text-center">
          <img src="https://media.istockphoto.com/id/2175461917/photo/smiling-woman-relaxing-with-digital-tablet-on-couch-at-home.webp?b=1&s=612x612&w=0&k=20&c=bVkczWtTzMqbUnQH8GQhAMkvD1ECdQvQvnnz3iUiz8Y=" class="carousel-img" alt="Competition">
        </div>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <div class="row align-items-center">
        <div class="col-md-6 carousel-text">
          <h1>Connect with a Community</h1>
          <p>Join a growing community of readers, writers, and learners from around the world.</p>
          <div> <a href="books.php"><button type="button" class="custom-btn"> Browse Books</button></a>
                <a href="competitions.php"><button type="button" class="custom-btn"> Join Competitions</button></div></a>
        </div>
        <div class="col-md-6 text-center">
          <img src="https://media.istockphoto.com/id/1288457495/photo/caucasian-woman-reading-an-e-book-in-the-e-book-reader.jpg?s=612x612&w=0&k=20&c=8bCpjsQlh-D8baIs3_fA3VmWqQc1s0sJh32Ps3IsOCs=" class="carousel-img" alt="Community">
        </div>
      </div>
    </div>

  </div>

  <!-- Carousel Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#textImageCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#textImageCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<div class="line-with-text">Some Quality Items</div>

<!-- ✅ Featured Books Section -->
<div class="container mt-5">
  <h2 class="text-center mb-4" style="color: #6f4e37;">Best Selling Books</h2>
  <div class="row">
    <?php foreach ($books as $book): ?>
      <div class="col-12 col-sm-6 col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0" style="border-radius: 12px;">
          <a href="book_detail.php?id=<?= $book['id'] ?>" class="text-decoration-none">
            <div class="book-tilt position-relative">
              <div class="book-cover-wrapper">
                <img src="<?= htmlspecialchars($book['image']) ?>" 
                     alt="<?= htmlspecialchars($book['title']) ?>" 
                     class="book-cover-img img-fluid w-100" 
                     style="object-fit: cover; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <a href="book_detail.php?id=<?= $book['id'] ?>" 
                   class="view-details-btn d-none d-md-block">View Details</a>
              </div>
            </div>
          </a>

          <div class="card-body text-center p-3" 
               style="background-color: #fffdf7; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
            <a href="book_detail.php?id=<?= $book['id'] ?>" style="text-decoration: none; color:#3d2b1f">
              <h5 class="card-title text-brown mb-2 text-truncate"><?= htmlspecialchars($book['title']) ?></h5>
            </a>
            <p class="text-muted mb-1">Rs. <?= number_format($book['price']) ?></p>

            <?php if (isset($_SESSION['user_id'])): ?>
              <p class="small text-muted" style="max-height: 50px; overflow: hidden;">
                <?= htmlspecialchars($book['description']) ?>
              </p>
              <form action="add_to_cart.php" method="POST" class="mt-2">
                <input type="hidden" name="title" value="<?= $book['title'] ?>">
                <input type="hidden" name="price" value="<?= $book['price'] ?>">
                <input type="hidden" name="format" value="<?= $book['format'] ?>">
                <button type="submit" class="btn login-btn style="border-radius: 8px;">
                  Add to Cart
                </button>
              </form>
            <?php else: ?>
              <p class="text-muted">Login to view details & order</p>
              <a href="login.php?redirect=books.php" class="btn login-btn style="border-radius: 8px;">Login</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>


<!-- ✅ Success Popup -->
<?php if ($message): ?>
  <div class="popup">
    <span><?= $cartCount ?> item(s)</span>
    <a href="cart.php">View Cart</a>
    <span class="price">Added!</span>
  </div>
  <script>
    setTimeout(() => {
      document.querySelector('.popup').style.display = 'none';
    }, 4000);
  </script>
<?php endif; ?>

  <!-- Horizontal Line -->
  <hr class="custom-line">
   
   <!-- Section with 2 Competitions -->
<div class="comp-section">
  <h1 class="comp-title">Current Competitions</h1>     

  <!-- Story Writing -->
  <div class="comp-card">
    <h3>Story Writing Competition</h3>
    <p>Duration: 7 days</p>
    <p>
     Submit your creative stories and win exciting prizes! The best story will be published in our next journal.
    </p>
    <h4>Prize: $500 + Publication</h4>
    <a href="competitions.php" style="text-decoration: none;">
      <button class="start-btn">Participate now</button>
    </a>
  </div>

  <!-- Essay Writing -->
  <div class="comp-card">
    <h3>Essay Writing Competition</h3>
    <p>Duration: 3 hours</p>
    <p>
      Quick essay challenge! Write on given topics within 3 hours and win educational books.
    </p>
    <h4>Prize: Educational Books</h4>
    <a href="competitions.php" style="text-decoration: none;">
      <button class="start-btn">Start Competition</button>
    </a>
  </div>
</div>

          <!-- 🏆 Winners -->
<style>
  .winner-container {
    padding: 50px 20px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    background: #fffaf0; /* subtle cream bg */
  }

  .winner-title {
    color: #6f4e37;
    font-weight: bold;
  }

  .winner-card {
    border: 1px solid #d4af37; /* gold border */
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    color: #3d2b1f;
    font-weight: 500;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    background: #fff;
  }

  .winner-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.12);
  }

  .winner-name {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 5px;
  }

  .winner-topic {
    color: #8b5e3c; /* brown accent */
    font-style: italic;
    font-size: 0.9rem;
  }
</style>

<div class="container winner-container text-center">
  <h1 class="winner-title mb-4">Recent Winners</h1>
  <div class="row justify-content-center">
    <?php if (mysqli_num_rows($winner_result) > 0): ?>
      <?php while ($winner = mysqli_fetch_assoc($winner_result)): ?>
        <!-- ✅ Responsive Cards -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="winner-card">
            <div class="winner-name"><?= htmlspecialchars($winner['user_name']) ?></div>
            <div class="winner-topic"><?= htmlspecialchars($winner['topic_title']) ?></div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-muted">No winners declared yet.</p>
    <?php endif; ?>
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
          <li><a href="compitations.php">Competitions</a></li>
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


  <!-- JavaScript for Timers -->
  <script>
    let timers = {};

    function startTimer(id, seconds) {
      if (timers[id]) clearInterval(timers[id]);

      const display = document.getElementById(id + '-timer');
      let remaining = seconds;

      function updateTimer() {
        const hrs = Math.floor(remaining / 3600);
        const mins = Math.floor((remaining % 3600) / 60);
        const secs = remaining % 60;

        display.textContent = `Time Left: ${hrs}h ${mins}m ${secs}s`;

        if (remaining <= 0) {
          clearInterval(timers[id]);
          display.textContent = "Time's up!";
        }

        remaining--;
      }

      updateTimer(); // initial call
      timers[id] = setInterval(updateTimer, 1000);
    }
  </script>

  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
      
<!-- ✅ Add to Cart Popup + Cart Count Script -->
<style>
  .cart-popup {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    background-color: #3d2b1f;
    color: #fefaf3;
    padding: 15px 25px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
    z-index: 9999;
    animation: slideIn 0.5s ease-out;
  }

  .cart-popup a {
    color: #d4af37;
    font-weight: bold;
    text-decoration: underline;
  }

  @keyframes slideIn {
    from {
      opacity: 0;
      transform: translateX(-50%) translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }
  }

  .cart-count-badge {
    position: absolute;
    top: -6px;
    right: -8px;
    background-color: #fefaf3;
    color: #3d2b1f;
    font-size: 14px;
    padding: 2px 6px;
    border-radius: 50%;
    font-weight: bold;
  }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const forms = document.querySelectorAll("form[action='add_to_cart.php']");
  forms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(form);
      fetch("add_to_cart.php", {
        method: "POST",
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          updateCartCount(data.cart_quantity);
          showCartPopup(data.added_quantity, data.added_title, data.added_price);
        }
      });
    });
  });

  function updateCartCount(count) {
    const cartBadge = document.getElementById("cart-count");
    if (cartBadge) {
      cartBadge.textContent = count;
      cartBadge.style.display = count > 0 ? "inline-block" : "none";
    }
  }

  function showCartPopup(quantity, title, price) {
    const popup = document.createElement("div");
    popup.className = "cart-popup";
    popup.innerHTML = `
      <span>📚 ${quantity} × ${title}</span>
      <a href="cart.php">View Cart</a>
      <span>Rs. ${price}</span>
    `;
    document.body.appendChild(popup);
    setTimeout(() => popup.remove(), 3500);
  }
});
</script>




</body>
</html>
