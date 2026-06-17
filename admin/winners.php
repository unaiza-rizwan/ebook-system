<?php
include 'auth_check.php';
include 'db_config.php';
include 'admin_header.php';

// ✅ Fetch all winners with joined user and competition info
$query = "
    SELECT 
        winners.id,
        winners.prize,
        winners.declared_at,
        accounts.name AS user_name,
        essay_topics.title AS competition_title
    FROM winners
    JOIN accounts ON winners.user_id = accounts.id
    JOIN essay_topics ON winners.competition_id = essay_topics.id
    ORDER BY winners.declared_at DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("❌ SQL Error: " . mysqli_error($conn));
}
?>

<div class="container mt-5">
    <div class="card p-4 shadow rounded-4">
        <h3 class="mb-4 text-success text-center">🏅 Declared Winners</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Competition</th>
                        <th>Prize</th>
                        <th>Declared At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['user_name']) ?></td>
                                <td><?= htmlspecialchars($row['competition_title']) ?></td>
                                <td><strong><?= htmlspecialchars($row['prize']) ?></strong></td>
                                <td><?= date("d M Y, h:i A", strtotime($row['declared_at'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">No winners declared yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-4">
            <a href="dashboard.php" class="btn btn-outline-secondary">⬅ Back to Dashboard</a>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
