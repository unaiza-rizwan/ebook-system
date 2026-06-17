<?php
session_start();
include 'db_config.php';

$categorySearch = isset($_GET['category']) ? trim($_GET['category']) : '';

if ($categorySearch !== '') {
    $stmt = $conn->prepare("SELECT * FROM books WHERE category LIKE ?");
    $likeSearch = "%" . $categorySearch . "%";
    $stmt->bind_param("s", $likeSearch);
    $stmt->execute();
    $books = $stmt->get_result();
} else {
    $books = $conn->query("SELECT * FROM books");
}


$is_logged_in = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);

if (isset($_SESSION['message'])): ?>
  <div class="alert alert-success text-center"><?= $_SESSION['message'] ?></div>
  <?php unset($_SESSION['message']); ?>
<?php endif;

// 🧠 Fetch books grouped by category
$categories = [];
$cat_query = mysqli_query($conn, "SELECT DISTINCT category FROM books ORDER BY category ASC");
while ($cat_row = mysqli_fetch_assoc($cat_query)) {
    $categories[] = $cat_row['category'];
}

$books_by_category = [];

foreach ($categories as $cat) {
    $cat_safe = mysqli_real_escape_string($conn, $cat);
    $result = mysqli_query($conn, "SELECT * FROM books WHERE category = '$cat_safe' ORDER BY id DESC");
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $books_by_category[$cat][] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>EBook | Explore Books</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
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
      width: 40%;
      height: 2px;
      background-color: #5c4033;
    }
    .section-heading::before {
      left: 0;
    }
    .section-heading::after {
      right: 0;
    }
    .section-heading h2 {
      display: inline-block;
      padding: 0 30px;
      font-size: 28px;
      background-color: #f5deb3;
      color: #5c4033;
      font-weight: bold;
    }
    .book-info {
      background-color: #fff;
      padding: 15px;
      margin-top: 10px;
      border-radius: 10px;
      text-align: center;
    }
    .book-info h5 {
      color: #5c4033;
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

    .login-btn {
      background-color: #c4b481ff;
      color: #3d2b1f;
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
    #cart-popup {
      display: none;
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: #3d2b1f;
      color: #fefaf3;
      padding: 14px 20px;
      border-radius: 12px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.2);
      z-index: 9999;
      display: flex;
      align-items: center;
      gap: 20px;
      min-width: 300px;
      justify-content: space-between;
      font-family: 'Georgia', serif;
    }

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

<div class="text-center py-4 bg-warning-subtle">
  <h1 class="fw-bold text-brown"> Our Book Collection</h1>
</div>
<div class="container mt-5">
  <form method="GET" class="d-flex justify-content-center mb-4">
    <input type="text" name="category" class="form-control w-50 me-2" placeholder="Search by category (e.g. Comics, Novels)" value="<?= isset($_GET['category']) ? htmlspecialchars($_GET['category']) : '' ?>">
    <button type="submit" class="btn" style="background-color:#3d2b1f; color:white;">Search</button>
  </form>
</div>
<?php if ($categorySearch !== ''): ?>
  <div class="container mb-5">
    <div class="section-heading">
      <h2> "<?= htmlspecialchars($categorySearch) ?>"</h2>
    </div>
    <div class="row">
      <?php if ($books->num_rows > 0): ?>
        <?php while ($book = $books->fetch_assoc()): ?>
          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0" style="border-radius: 12px;">
              <a href="book_detail.php?id=<?= $book['id'] ?>">
                <div class="book-tilt position-relative">
                  <div class="book-cover-wrapper">
                    <img src="<?= htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="book-cover-img">
                    <a href="book_detail.php?id=<?= $book['id'] ?>" class="view-details-btn">View Details</a>
                  </div>
                </div>
              </a>
              <div class="card-body text-center p-3" style="background-color: #fffdf7; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                <a href="book_detail.php?id=<?= $book['id'] ?>" style="text-decoration: none; color:#3d2b1f">
                  <h5 class="card-title"><?= htmlspecialchars($book['title']) ?></h5>
                </a>
                <p class="text-muted mb-1">Rs. <?= number_format($book['price']) ?></p>
                <?php if ($is_logged_in): ?>
                  <p style="font-size: 14px; max-height: 45px; overflow: hidden;">
                    <?= htmlspecialchars($book['description']) ?>
                  </p>
                  <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="title" value="<?= $book['title'] ?>">
                    <input type="hidden" name="price" value="<?= $book['price'] ?>">
                    <input type="hidden" name="format" value="<?= $book['format'] ?>">
                    <button type="submit" class="login-btn">Add to Cart</button>
                  </form>
                <?php else: ?>
                  <p class="text-muted">Login to view details & order</p>
                  <a href="login.php?redirect=books.php" class="btn login-btn"> Login</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="text-center text-muted">No books found in this category.</div>
      <?php endif; ?>
    </div>
  </div>
<?php else: ?>
  <?php foreach ($books_by_category as $category => $books): ?>
    <div id="<?= strtolower(str_replace(' ', '-', $category)) ?>" class="container mb-5">
      <div class="section-heading">
        <h2><?= htmlspecialchars($category) ?></h2>
      </div>
      <div class="row">
        <?php foreach ($books as $book): ?>
          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0" style="border-radius: 12px;">
              <a href="book_detail.php?id=<?= $book['id'] ?>">
                <div class="book-tilt position-relative">
                  <div class="book-cover-wrapper">
                    <img src="<?= htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="book-cover-img">
                    <a href="book_detail.php?id=<?= $book['id'] ?>" class="view-details-btn">View Details</a>
                  </div>
                </div>
              </a>
              <div class="card-body text-center p-3" style="background-color: #fffdf7; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                <a href="book_detail.php?id=<?= $book['id'] ?>" style="text-decoration: none; color:#3d2b1f">
                  <h5 class="card-title"><?= htmlspecialchars($book['title']) ?></h5>
                </a>
                <p class="text-muted mb-1">Rs. <?= number_format($book['price']) ?></p>
                <?php if ($is_logged_in): ?>
                  <p style="font-size: 14px; max-height: 45px; overflow: hidden;">
                    <?= htmlspecialchars($book['description']) ?>
                  </p>
                  <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="title" value="<?= $book['title'] ?>">
                    <input type="hidden" name="price" value="<?= $book['price'] ?>">
                    <input type="hidden" name="format" value="<?= $book['format'] ?>">
                    <button type="submit" class="login-btn">Add to Cart</button>
                  </form>
                <?php else: ?>
                  <p class="text-muted">Login to view details & order</p>
                  <a href="login.php?redirect=books.php" class="btn login-btn"> Login</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <h5>About EBook</h5>
        <p>EBook is your gateway to knowledge. Read from a rich collection of digital books,
          join competitions, and become part of a vibrant community of readers.</p>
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

<script>
function updateCartCount() {
  let count = localStorage.getItem('cartCount') || 0;
  document.getElementById('cart-count').textContent = count;
}
function showCartPopup(qty, price) {
  document.getElementById('popup-qty').textContent = qty;
  document.getElementById('popup-price').textContent = price;
  const popup = document.getElementById('cart-popup');
  popup.style.display = 'flex';
  setTimeout(() => {
    popup.style.display = 'none';
  }, 4000);
}
function addToCart(title, price) {
  fetch('add_to_cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({ title, price, quantity: 1 })
  }).then(res => {
    let count = parseInt(localStorage.getItem('cartCount') || 0);
    count += 1;
    localStorage.setItem('cartCount', count);
    updateCartCount();
    showCartPopup(1, price);
  });
}
updateCartCount();
</script>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
