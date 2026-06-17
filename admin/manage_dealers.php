<?php
include 'auth_check.php';
include '../db_config.php';
include 'admin_header.php';

$msg = '';

// Handle Add Dealer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_dealer'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $contact  = mysqli_real_escape_string($conn, $_POST['contact']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);

    $insert = "INSERT INTO dealers (name, location, contact, email)
               VALUES ('$name', '$location', '$contact', '$email')";

    if (mysqli_query($conn, $insert)) {
        $msg = "✅ Dealer added successfully.";
    } else {
        $msg = "❌ Failed to add dealer: " . $conn->error;
    }
}

// Handle Delete Dealer
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if (mysqli_query($conn, "DELETE FROM dealers WHERE id = $id")) {
        $msg = "🗑️ Dealer deleted.";
    } else {
        $msg = "❌ Failed to delete dealer: " . $conn->error;
    }
}

// Fetch all dealers
$dealers = mysqli_query($conn, "SELECT * FROM dealers ORDER BY id DESC");
?>

<div class="container mt-4">

  <!-- 🔹 Back to Dashboard Button -->
  <div class="mb-3">
    <a href="dashboard.php" class="btn fw-bold btn-alt">
      ⬅ Back to Dashboard
    </a>
  </div>

  <!-- Add Dealer Form -->
  <div class="card shadow p-4 rounded-4 border-0 mb-4 cream-card">
    <h3 class="text-center mb-4" style="color:#6f4e37;">📦 Manage Book Dealers</h3>

    <?php if ($msg): ?>
        <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="POST">
        <h5 class="mb-3" style="color:#6f4e37;">➕ Add New Dealer</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <input type="text" name="name" class="form-control" placeholder="Dealer Name" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="location" class="form-control" placeholder="Location" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="contact" class="form-control" placeholder="Contact" required>
            </div>
            <div class="col-md-3">
                <input type="email" name="email" class="form-control" placeholder="Email">
            </div>
            <div class="col-md-12 text-end">
                <button type="submit" name="add_dealer" class="action-btn edit-btn mt-3">➕ Add Dealer</button>
            </div>
        </div>
    </form>
  </div>

  <!-- Dealers List -->
  <div class="card shadow p-4 rounded-4 border-0 cream-card">
    <h5 class="mb-3" style="color:#6f4e37;">📋 Existing Dealers</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($dealers) > 0): ?>
                <?php while ($d = mysqli_fetch_assoc($dealers)): ?>
                    <tr>
                        <td><?= $d['id'] ?></td>
                        <td><?= htmlspecialchars($d['name']) ?></td>
                        <td><?= htmlspecialchars($d['location']) ?></td>
                        <td><?= htmlspecialchars($d['contact']) ?></td>
                        <td><?= htmlspecialchars($d['email']) ?></td>
                        <td>
                            <a href="edit_dealer.php?id=<?= $d['id'] ?>" class="action-btn edit-btn">✏️ Edit</a> 
                            <a href="?delete=<?= $d['id'] ?>" class="action-btn delete-btn"
                               onclick="return confirm('Are you sure you want to delete this dealer?')">🗑️ Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No dealers found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
  </div>
</div>

<style>
body {
    background-color:#f5e8d0; /* Full cream website */
}

/* Cream card design */
.cream-card {
    background-color: #f8f1e4; /* Light cream */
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

/* Table styling */
.custom-table th {
    background-color: #6f4e37;
    color: #fff;
}
.custom-table td {
    background-color: #f8f1e4;
    color: #6f4e37;
    vertical-align: middle;
}
.custom-table tbody tr:nth-child(even) td {
    background-color: #f3e5c9; /* lighter cream for alternate rows */
}
.custom-table tbody tr:hover td {
    background-color: #e6d5b8 !important;
}

/* Action buttons */
.action-btn {
    padding: 8px 18px;
    border-radius: 25px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: all 0.3s ease-in-out;
    font-size: 0.9rem;
    border: none;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

/* Edit button - soft brown */
.edit-btn {
    background: linear-gradient(135deg, #d2b48c, #c19a6b);
    color: white;
}
.edit-btn:hover {
    background: linear-gradient(135deg, #c19a6b, #a67c52);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* Delete button - dark brown red */
.delete-btn {
    background: linear-gradient(135deg, #b95c4c, #a94442);
    color: white;
}
.delete-btn:hover {
    background: linear-gradient(135deg, #a94442, #8b322c);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
</style>

<?php include 'admin_footer.php'; ?>
