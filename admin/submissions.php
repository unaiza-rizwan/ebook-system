<?php
include 'auth_check.php';
include 'db_config.php';
include 'admin_header.php';

// ✅ Fetch submissions
$query = "
    SELECT 
        submissions.id,
        accounts.name AS user_name,
        essay_topics.title AS topic_title,
        submissions.file,
        submissions.submitted_at,
        submissions.status
    FROM submissions
    JOIN accounts ON submissions.user_id = accounts.id
    JOIN essay_topics ON submissions.topic_id = essay_topics.id
    ORDER BY submissions.submitted_at DESC
";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("❌ SQL Error: " . mysqli_error($conn));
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
    <h3 class="text-center mb-4" style="color:#6f4e37;">📥 Submissions</h3>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center custom-table">
        <thead>
          <tr style="background-color:#6f4e37; color:#fff;">
            <th>ID</th>
            <th>User</th>
            <th>Topic</th>
            <th>File</th>
            <th>Submitted At</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr class="status-<?= $row['status'] ?>">
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['user_name']) ?></td>
                    <td><?= htmlspecialchars($row['topic_title']) ?></td>
                    <td>
                        <a href="essays/<?= htmlspecialchars($row['file']) ?>" target="_blank" class="action-btn view-btn">
                            📄 View File
                        </a>
                    </td>
                    <td><?= $row['submitted_at'] ?></td>
                    <td>
                        <span class="badge bg-<?= $row['status'] == 'approved' ? 'success' : ($row['status'] == 'pending' ? 'warning text-dark' : 'danger') ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="mark_winner.php?id=<?= $row['id'] ?>" class="action-btn edit-btn">
                            🏆 Mark Winner
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">No submissions yet.</td>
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

  /* Table Row Colors */
  .status-approved {
    background-color: #f3e5c0 !important;
  }
  .status-pending {
    background-color: #f8e9c5 !important;
  }
  .status-rejected {
    background-color: #f6d9c9 !important;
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
</style>

<?php include 'admin_footer.php'; ?>
