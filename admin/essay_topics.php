<?php
include 'auth_check.php';
include 'db_config.php';
include 'admin_header.php';

$success = "";

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $start       = $_POST['start_date'];
    $end         = $_POST['end_date'];
    $timer       = $_POST['timer_limit'];

    $stmt = $conn->prepare("INSERT INTO essay_topics (title, description, start_date, end_date, timer_limit) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $title, $description, $start, $end, $timer);
    $stmt->execute();

    $success = "✅ Essay topic added successfully!";
}

// Fetch topics
$result = $conn->query("SELECT * FROM essay_topics ORDER BY start_date DESC");
?>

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

  /* Card style */
  .card {
    background-color: #ebdbc0;
    border: none;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  }
  .card h3, .card h4 {
    color: #6f4e37;
    font-weight: bold;
  }

  /* Submit button */
  .btn-custom {
    background-color: #6f4e37;
    color: #fff5e1;
    border-radius: 25px;
    padding: 10px 20px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    border: none;
    font-weight: bold;
    transition: 0.3s;
  }
  .btn-custom:hover {
    background-color: #4b3621;
    color: white;
    transform: translateY(-2px);
  }

  /* Table */
  .custom-table th {
    background-color: #6f4e37;
    color: white;
    text-align: center;
  }
  .custom-table td {
    background-color: #f8f1e4;
    color: #6f4e37;
    vertical-align: middle;
  }
  .custom-table tbody tr:hover td {
    background-color: #e6d5b8 !important;
  }

  footer {
    margin: 0;
    width: 100%;
  }
</style>

<div class="container-fluid mt-4">

  <!-- 🔹 Back to Dashboard Button -->
  <div class="mb-3">
    <a href="dashboard.php" class="btn fw-bold btn-alt">
      ⬅ Back to Dashboard
    </a>
  </div>

  <div class="container">

    <!-- Add Topic Card -->
    <div class="card shadow p-4 rounded-4 mb-4">
      <h3 class="text-center mb-4">📝 Add Essay Competition Topic</h3>

      <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-bold">Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold">Description / Rules</label>
          <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Start Date</label>
            <input type="date" name="start_date" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">End Date</label>
            <input type="date" name="end_date" class="form-control" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-bold">Timer Limit (in minutes)</label>
          <input type="number" name="timer_limit" class="form-control" value="180" required>
        </div>

        <button type="submit" class="btn-custom w-100">➕ Add Topic</button>
      </form>
    </div>

    <!-- Topics Table Card -->
    <div class="card shadow p-4 rounded-4">
      <h4 class="mb-3">📋 Existing Topics</h4>
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center custom-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Description</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th>Timer</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= $row['id'] ?></td>
                  <td><?= htmlspecialchars($row['title']) ?></td>
                  <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
                  <td><?= $row['start_date'] ?></td>
                  <td><?= $row['end_date'] ?></td>
                  <td><?= $row['timer_limit'] ?> min</td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center">No topics found</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<?php include 'admin_footer.php'; ?>
