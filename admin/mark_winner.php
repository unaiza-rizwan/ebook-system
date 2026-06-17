<?php
include 'auth_check.php';
include 'db_config.php';
include 'admin_header.php';

$msg = '';
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: submissions.php");
    exit;
}

// ✅ Fetch submission
$query = "SELECT * FROM submissions WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    $msg = "❌ Submission not found.";
} else {
    $submission = mysqli_fetch_assoc($result);

    // ✅ Handle prize form
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $prize = mysqli_real_escape_string($conn, $_POST['prize']);

        $insert = "
            INSERT INTO winners (user_id, competition_id, prize, declared_at)
            VALUES (
                {$submission['user_id']},
                {$submission['topic_id']},
                '$prize',
                NOW()
            )
        ";

        $update = "UPDATE submissions SET status = 'winner' WHERE id = {$submission['id']}";

        if (mysqli_query($conn, $insert) && mysqli_query($conn, $update)) {
            $msg = "✅ Submission marked as winner successfully!";
        } else {
            $msg = "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>

<div class="container mt-4">

  <!-- 🔹 Back button -->
  <div class="mb-3">
    <a href="submissions.php" class="btn fw-bold btn-alt">
      ⬅ Back to Submissions
    </a>
  </div>

  <div class="card shadow p-4 rounded-4 border-0" style="background-color: #ebdbc0;">
      <h3 class="text-center mb-4" style="color:#6f4e37;">🏆 Mark Submission as Winner</h3>

      <?php if ($msg): ?>
          <div class="alert alert-info text-center fw-semibold"><?= htmlspecialchars($msg) ?></div>
      <?php endif; ?>

      <?php if (!empty($submission)): ?>
          <!-- ✅ Submission Details Table -->
          <div class="table-responsive mb-4">
            <table class="table table-bordered table-hover align-middle text-center custom-table">
              <thead>
                <tr style="background-color:#6f4e37; color:#fff;">
                  <th>Submission ID</th>
                  <th>User ID</th>
                  <th>Competition ID</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><?= htmlspecialchars($submission['id']) ?></td>
                  <td><?= htmlspecialchars($submission['user_id']) ?></td>
                  <td><?= htmlspecialchars($submission['topic_id']) ?></td>
                  <td>
                      <span class="badge bg-<?= $submission['status'] == 'winner' ? 'success' : 'secondary' ?>">
                          <?= ucfirst($submission['status']) ?>
                      </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- ✅ Prize Form -->
          <form method="POST" class="mt-3">
              <div class="mb-3">
                  <label class="form-label fw-semibold">🏅 Enter Prize</label>
                  <input type="text" name="prize" class="form-control shadow-sm" placeholder="e.g. 1st Prize - Gold Medal" required>
              </div>

              <div class="d-flex justify-content-end gap-2">
                  <button type="submit" class="action-btn edit-btn">✅ Declare Winner</button>
                  <a href="submissions.php" class="action-btn delete-btn">❌ Cancel</a>
              </div>
          </form>
      <?php endif; ?>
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

  /* Table (cream theme like submissions.php) */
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
    padding: 8px 18px;
    border-radius: 30px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: 0.2s ease-in-out;
    font-size: 0.9rem;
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
</style>

<?php include 'admin_footer.php'; ?>
