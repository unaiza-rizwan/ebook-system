<?php
include 'auth_check.php';
include 'db_config.php';
include 'admin_header.php';

// Fetch all books
$result = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>

<div class="container-fluid mt-4">

  <!-- 🔹 Back to Dashboard Button -->
  <div class="mb-3">
    <a href="dashboard.php" class="btn fw-bold btn-alt">
      ⬅ Back to Dashboard
    </a>
  </div>

  <div class="card shadow p-4 rounded-4 border-0" style="background-color: #ebdbc0;">
    <h3 class="text-center mb-4" style="color:#6f4e37;">📚 View All Books</h3>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle custom-table">
        <thead>
          <tr style="background-color:#6f4e37; color:#fff;">
            <th>ID</th>
            <th>Cover</th>
            <th>Title</th>
            <th>Author</th>
            <th>Format</th>
            <th>Category</th>
            <th>Price</th>
            <th>Shipping</th>
            <th>Featured</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>

                <!-- Cover / File Column -->
                <td>
                  <?php if (!empty($row['image'])): ?>
                    <img src="../<?= htmlspecialchars($row['image']) ?>" width="50" height="70" style="object-fit:cover;" />
                  <?php else: ?>
                    N/A
                  <?php endif; ?>
                </td>

                <!-- Title -->
                <td><?= !empty($row['title']) ? htmlspecialchars($row['title']) : 'N/A' ?></td>

                <!-- Author -->
                <td><?= !empty($row['author']) ? htmlspecialchars($row['author']) : 'N/A' ?></td>

                <!-- Format -->
                <td><?= !empty($row['format']) ? htmlspecialchars($row['format']) : 'N/A' ?></td>

                <!-- Category -->
                <td><?= !empty($row['category']) ? htmlspecialchars($row['category']) : 'N/A' ?></td>

                <!-- Price -->
                <td><?= $row['price'] !== null ? '₨ ' . number_format($row['price']) : 'N/A' ?></td>

                <!-- Featured -->
                <td>
                  <?php
                    if ($row['is_featured'] === null || $row['is_featured'] === '') {
                      echo 'N/A';
                    } else {
                      echo $row['is_featured'] ? '✅' : '❌';
                    }
                  ?>
                </td>

                <!-- Actions -->
                <td>
                  <div class="d-flex justify-content-center gap-2">
                    <a href="view_book_details.php?id=<?= $row['id'] ?>" class="action-btn view-btn">👁 View</a>
                    <a href="edit_book.php?id=<?= $row['id'] ?>" class="action-btn edit-btn">✏ Edit</a>
                    <a href="delete_book.php?id=<?= $row['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure?')">🗑 Delete</a>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="10" class="text-center">No books found</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<style>
  body {
    background-color: #f5e8d0;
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

  /* Table */
  .custom-table th, .custom-table td {
    background-color: #f8f1e4;
    color: #6f4e37;
    vertical-align: middle;
  }
  .custom-table tbody tr:hover td {
    background-color: #e6d5b8 !important;
  }

  /* Action buttons */
  .action-btn {
    padding: 6px 15px;
    border-radius: 30px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: 0.2s ease-in-out;
    font-size: 0.9rem;
  }
  .view-btn {
    background: #c19a6b;
    color: white;
  }
  .view-btn:hover {
    background: #a67c52;
  }
  .edit-btn {
    background: #deb887;
    color: white;
  }
  .edit-btn:hover {
    background: #cd9b6a;
  }
  .delete-btn {
    background: #8b4513;
    color: white;
  }
  .delete-btn:hover {
    background: #5c2e0f;
  }

  /* Footer Fix */
  footer {
    margin: 0;
    width: 100%;
  }
</style>

<?php include 'admin_footer.php'; ?>
