<?php
include 'auth_check.php';
include 'db_config.php';
include 'admin_header.php';

$msg = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = mysqli_real_escape_string($conn, $_POST['title']);
    $description  = mysqli_real_escape_string($conn, $_POST['description']);
    $start_date   = $_POST['start_date'];
    $end_date     = $_POST['end_date'];
    $timer_limit  = (int) $_POST['timer_limit'];

    $insert = "INSERT INTO essay_topics (title, description, start_date, end_date, timer_limit)
               VALUES ('$title', '$description', '$start_date', '$end_date', $timer_limit)";

    if (mysqli_query($conn, $insert)) {
        $msg = "✅ Competition added successfully.";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}

// Fetch all competitions
$competitions = mysqli_query($conn, "SELECT * FROM essay_topics ORDER BY id DESC");
?>

<style>
    body {
        background-color: #f5e8d0;
    }

    /* Back button */
    .btn-alt {
        background-color: #A0522D; 
        color: #fff; 
        border: none; 
        border-radius: 12px; 
        padding: 10px 20px; 
        transition: 0.3s;
    }
    .btn-alt:hover {
        background-color: #6f4e37;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.25);
    }

    /* Card styling */
    .card {
        background-color: #ebdbc0;
        border: none;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .card h3, .card h4 {
        color: #6f4e37;
        font-weight: bold;
    }

    /* Button styling */
    .btn-custom {
        background-color: #6f4e37;
        color: #fff5e1;
        border-radius: 25px;
        padding: 8px 18px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        border: none;
    }
    .btn-custom:hover {
        background-color: #4b3621;
        color: white;
    }

    /* Table styling */
    .custom-table th {
        background-color: #a47551;
        color: white;
    }
    .custom-table td {
        background-color: #f8f1e4;
        color: #6f4e37;
        vertical-align: middle;
    }
    .custom-table tbody tr:hover td {
        background-color: #e6d5b8 !important;
    }
</style>

<div class="container-fluid mt-4">

    <!-- Back Button -->
    <div class="mb-3">
        <a href="dashboard.php" class="btn fw-bold btn-alt">⬅ Back to Dashboard</a>
    </div>

    <!-- Add Competition -->
    <div class="container mt-4">
        <div class="card shadow p-4 rounded-4">
            <h3 class="text-center mb-4">📢 Add Competition</h3>

            <?php if ($msg): ?>
                <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>

            <form method="POST" class="mb-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description / Rules</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Timer Limit (in minutes)</label>
                        <input type="number" name="timer_limit" class="form-control" min="1" required>
                    </div>
                </div>

                <button type="submit" class="btn-custom w-100 fw-bold">➕ Add Competition</button>
            </form>
        </div>

        <!-- Existing Competitions -->
        <div class="card shadow p-4 rounded-4 mt-5">
            <h4 class="mb-3">📋 Existing Competitions</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle custom-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Timer (min)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($competitions) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($competitions)): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                    <td><?= $row['start_date'] ?></td>
                                    <td><?= $row['end_date'] ?></td>
                                    <td><?= $row['timer_limit'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No competitions found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
