<?php
include 'auth_check.php';
include '../db_config.php';
include 'admin_header.php';

$msg = '';

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete = mysqli_query($conn, "DELETE FROM accounts WHERE id = $id AND role_id = 2");
    if ($delete) {
        $msg = "🗑️ User deleted successfully.";
    } else {
        $msg = "❌ Failed to delete user: " . $conn->error;
    }
}

// Fetch only normal users
$users = mysqli_query($conn, "SELECT * FROM accounts WHERE role_id = 2 ORDER BY id DESC");
if (!$users) {
    die("❌ Query failed: " . $conn->error);
}
?>

<div class="container mt-4">

  <!-- 🔹 Back to Dashboard Button -->
  <div class="mb-3">
    <a href="dashboard.php" class="btn fw-bold btn-alt">
      ⬅ Back to Dashboard
    </a>
  </div>

    <div class="card shadow p-4 rounded-4 border-0" style="background-color: #ebdbc0;">
        <h3 class="text-center mb-4" style="color:#6f4e37;">👤 Manage Registered Users</h3>

        <?php if ($msg): ?>
            <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center custom-table">
                <thead>
                    <tr style="background-color:#6f4e37; color:#fff;">
                        <th style="width:5%;">ID</th>
                        <th style="width:25%;">Name</th>
                        <th style="width:30%;">Email</th>
                        <th style="width:15%;">Role</th>
                        <th style="width:15%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($u = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td>User</td>
                        <td>
                            <a href="?delete=<?= $u['id'] ?>" 
                               onclick="return confirm('Are you sure you want to delete this user?')"
                               class="btn btn-sm btn-danger">🗑️ Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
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
</style>

<?php include 'admin_footer.php'; ?>
