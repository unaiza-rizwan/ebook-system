<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    // Not logged in, redirect to login page
    header("Location: login.php");
    exit();
}


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo "Invalid book ID!";
  exit;
}

$book_id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM books WHERE id = $book_id");
$book = mysqli_fetch_assoc($result);

if (!$book) {
  echo "Book not found!";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= htmlspecialchars($book['title']) ?> | EBook</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #fefaf3;
      color: #3d2b1f;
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
    .nav-link {
      color: #f5deb3 !important;
      padding: 0.5rem 1rem;
    }
    .nav-link:hover {
      background-color: #6f4e37;
      border-radius: 5px;
    }
      /* Back button */
  .btn-alt {
    background-color:#A0522D; 
    color:#fff; 
    border:none; 
    border-radius:12px; 
    padding:10px 20px; 
    transition:0.3s;
  }
  .btn-alt:hover {
    background-color: #6f4e37;
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.25);
  }
    .book-wrapper {
      background: #fffdf7;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.05);
      padding: 30px;
    }
    .book-image {
      width: 100%;
      height: 350px;
      object-fit: cover;
      border-radius: 10px;
    }
    .btn-order {
      background-color: #3d2b1f;
      color: white;
      font-weight: bold;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
    }
    .btn-order:hover {
      background-color: #5c4033;
    }
    .btn-login {
      background-color: #d4af37;
      color: #3d2b1f;
      padding: 10px 20px;
      font-weight: bold;
      border-radius: 6px;
    }
    .btn-login:hover {
      background-color: #bfa76f;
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
    }
    .social-icons a:hover {
      color: #fff;
    }
  </style>
</head>
<body>

<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #3d2b1f;">
  <div class="container-fluid">
    <!-- Brand -->
    <a class="navbar-brand" href="./index.php">📚 <span style="color: white;">E</span>BOOK</a>

    <!-- Toggler button (for mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
      aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Collapsible content -->
    <div class="collapse navbar-collapse justify-content-center" id="navbarContent">
      <ul class="navbar-nav mb-2 mb-lg-0 gap-lg-3 text-center">
        <li class="nav-item">
          <a class="nav-link" href="./index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./books.php">Books</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./competitions.php">Competitions</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./contact.php">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./login.php">Login</a>
        </li>
      </ul>
    </div>

    <!-- Cart button (always visible, right side) -->
    <a href="./cart.php" class="btn btn-sm ms-2 d-flex align-items-center justify-content-center"
      style="background: #deb887; color: #3d2b1f; border-radius: 50%; width: 40px; height: 40px;">
      <i class="fas fa-shopping-cart"></i>
    </a>
  </div>
</nav>


<!-- Book Details -->
<div class="container my-5">
   <!-- 🔹 Back to Dashboard Button -->
  <div class="mb-3">
    <a href="./books.php" class="btn fw-bold btn-alt">
      ⬅ Back 
    </a>
  </div>
  <div class="book-wrapper row">
    <div class="col-md-5">
      <img src="<?= htmlspecialchars($book['image']) ?>" class="book-image" alt="<?= htmlspecialchars($book['title']) ?>">
    </div>
    <div class="col-md-7">
      <h2><?= htmlspecialchars($book['title']) ?></h2>
      <p><strong>Author:</strong> <?= htmlspecialchars($book['author']) ?></p>
      <p><strong>Category:</strong> <?= htmlspecialchars($book['category']) ?></p>
      <p><strong>Format:</strong> <?= htmlspecialchars($book['format']) ?></p>
      <p><strong>Price:</strong> Rs. <?= number_format($book['price']) ?></p>
      <hr>
      <p><strong>Description:</strong></p>
      <p><?= nl2br(htmlspecialchars($book['description'])) ?></p>

      <?php if (isset($_SESSION['user_id'])): ?>
      <form method="POST" action="./add_to_cart.php" class="mt-3">
  <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
  <input type="hidden" name="title" value="<?= htmlspecialchars($book['title']) ?>">
  <input type="hidden" name="price" value="<?= $book['price'] ?>">
  <input type="hidden" name="format" value="<?= $book['format'] ?>"> 
  <input type="hidden" name="weight" value="<?= $book['weight'] ?>"> 
  <input type="hidden" name="quantity" value="1">
  <button type="submit" class="btn-order">Add to Cart</button>
</form>


      <?php else: ?>
        <a href="login.php?redirect=book_detail.php?id=<?= $book['id'] ?>" class="btn btn-login mt-3">Login to Order</a>
      <?php endif; ?>
    </div>
  </div>
</div>



<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <h5>About EBook</h5>
        <p>EBook is your gateway to knowledge. Explore a rich collection of books and take part in essay competitions.</p>
      </div>
      <div class="col-md-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="../index.php">Home</a></li>
          <li><a href="../books.php">Browse Books</a></li>
          <li><a href="../competitions.php">Competitions</a></li>
          <li><a href="../login.php">Login</a></li>
          <li><a href="../contact.php">Contact</a></li>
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

 <!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
