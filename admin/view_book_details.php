<?php
include 'auth_check.php';
include 'db_config.php';
include 'admin_header.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('❌ Invalid Request'); window.location='view_book.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$book = $conn->query("SELECT * FROM books WHERE id = $id")->fetch_assoc();

if (!$book) {
    echo "<script>alert('❌ Book not found'); window.location='view_book.php';</script>";
    exit;
}
?>

<style>
    body {
        background-color: #f3e5d8;
        color: #4b3621;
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
    .card {
        background-color: #e9d5b7;
        border: none;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .card-title {
        color: #6f4e37;
        font-weight: bold;
    }
    .detail-label {
        font-weight: bold;
        color: #6f4e37;
    }
    /* Back Button */
    .btn-back {
        background-color: #A0522D;
        color: #fff5e1;
        border-radius: 25px;
        padding: 8px 18px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        transition: 0.3s;
        text-decoration: none;
        font-weight: bold;
    }
    .btn-back:hover {
        background-color: #6f4e37;
        color: white;
        transform: translateY(-2px);
    }
</style>

<div class="container-fluid mt-4">

  <!-- 🔹 Back to Dashboard Button -->
  <div class="mb-3">
    <a href="view_book.php" class="btn fw-bold btn-alt">
      ⬅ Back to Book List
    </a>
  </div>

    <div class="card p-4 rounded-4">
        <h3 class="text-center card-title">📖 Book Details</h3>
        <hr>

        <div class="row">
            <div class="col-md-4 text-center">
                <?php if (!empty($book['image']) && file_exists("../" . $book['image'])): ?>
                    <img src="../<?= $book['image'] ?>" alt="Cover" class="img-fluid rounded-3 shadow-sm" style="max-height:300px;">
                <?php else: ?>
                    <span class="text-muted">No Image Available</span>
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <p><span class="detail-label">Title:</span> <?= htmlspecialchars($book['title']) ?: 'N/A' ?></p>
                <p><span class="detail-label">Author:</span> <?= htmlspecialchars($book['author']) ?: 'N/A' ?></p>
                <p><span class="detail-label">Format:</span> <?= $book['format'] ?: 'N/A' ?></p>
                <p><span class="detail-label">Category:</span> <?= $book['category'] ?: 'N/A' ?></p>
                <p><span class="detail-label">Price:</span> <?= $book['price'] !== null ? 'Rs. ' . number_format($book['price']) : 'N/A' ?></p>
                <p><span class="detail-label">Description:</span> <?= !empty($book['description']) ? nl2br(htmlspecialchars($book['description'])) : 'No Description' ?></p>

                <?php if (!empty($book['file'])): ?>
                    <p><span class="detail-label">File:</span> <a href="../books/<?= $book['file'] ?>" target="_blank" class="btn btn-sm btn-secondary">📄 View PDF</a></p>
                <?php else: ?>
                    <p><span class="detail-label">File:</span> <span class="text-muted">N/A</span></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
