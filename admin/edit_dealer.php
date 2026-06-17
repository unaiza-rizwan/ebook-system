<?php
include 'auth_check.php';
include '../db_config.php';
include 'admin_header.php';

$msg = '';
$id = intval($_GET['id']);

// Fetch dealer
$dealer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM dealers WHERE id = $id"));
if (!$dealer) {
    die("<div class='container mt-5 alert alert-danger'>❌ Dealer not found.</div>");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $contact  = mysqli_real_escape_string($conn, $_POST['contact']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);

    $update = "UPDATE dealers SET 
                name = '$name',
                location = '$location',
                contact = '$contact',
                email = '$email'
               WHERE id = $id";

    if (mysqli_query($conn, $update)) {
        $msg = "✅ Dealer updated successfully.";
        $dealer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM dealers WHERE id = $id")); 
    } else {
        $msg = "❌ Update failed: " . $conn->error;
    }
}
?>

<div class="container mt-4">

  <!-- 🔹 Back to Dealers -->
  <div class="mb-3">
    <a href="manage_dealers.php" class="btn fw-bold btn-alt">
      ⬅ Back to Dealers
    </a>
  </div>

  <?php if ($msg): ?>
      <div class="alert alert-info"><?= $msg ?></div>
  <?php endif; ?>

  <!-- Edit Form -->
  <div class="card shadow p-4 rounded-4 border-0" style="background-color:#ebdbc0;">
      <h3 class="text-center mb-4" style="color:#6f4e37;">📝 Edit Dealer</h3>
      <form method="POST">
          <div class="row g-3">
              <div class="col-md-6">
                  <label class="form-label fw-bold" style="color:#6f4e37;">Dealer Name</label>
                  <input name="name" class="form-control" required value="<?= htmlspecialchars($dealer['name']) ?>">
              </div>
              <div class="col-md-6">
                  <label class="form-label fw-bold" style="color:#6f4e37;">Location</label>
                  <input name="location" class="form-control" required value="<?= htmlspecialchars($dealer['location']) ?>">
              </div>
              <div class="col-md-6">
                  <label class="form-label fw-bold" style="color:#6f4e37;">Contact</label>
                  <input name="contact" class="form-control" required value="<?= htmlspecialchars($dealer['contact']) ?>">
              </div>
              <div class="col-md-6">
                  <label class="form-label fw-bold" style="color:#6f4e37;">Email</label>
                  <input name="email" class="form-control" required value="<?= htmlspecialchars($dealer['email']) ?>">
              </div>
              <div class="col-md-12 text-end mt-4">
                  <button class="action-btn edit-btn">💾 Update Dealer</button>
              </div>
          </div>
      </form>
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

/* Action buttons (Save) */
.action-btn {
    padding: 10px 22px;
    border-radius: 25px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: all 0.3s ease-in-out;
    font-size: 1rem;
    border: none;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

/* Edit/Save button */
.edit-btn {
    background: linear-gradient(135deg, #d2b48c, #c19a6b);
    color: white;
}
.edit-btn:hover {
    background: linear-gradient(135deg, #c19a6b, #a67c52);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
</style>

<?php include 'admin_footer.php'; ?>
