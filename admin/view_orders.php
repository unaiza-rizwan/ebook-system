<?php
include 'auth_check.php';
include 'admin_header.php';
include "db_config.php";

// ✅ Update status or paid if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'] ?? 'Pending';
    $paid = isset($_POST['paid']) ? 1 : 0;

    // Ensure status is valid
    $valid_statuses = ['Pending', 'Delivered', 'Cancelled'];
    if (!in_array($new_status, $valid_statuses)) {
        $new_status = 'Pending';
    }

    $stmt = $conn->prepare("UPDATE orders SET status = ?, paid = ? WHERE id = ?");
    if (!$stmt) {
        die("❌ Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sii", $new_status, $paid, $order_id);

    if (!$stmt->execute()) {
        die("❌ Execute failed: " . $stmt->error);
    }

    // Refresh page to show updates
    header("Location: view_orders.php");
    exit;
}

// ✅ Fetch all orders with user info
$sql = "SELECT orders.*, accounts.name, accounts.email 
        FROM orders 
        JOIN accounts ON accounts.id = orders.user_id 
        ORDER BY order_date DESC";
$result = $conn->query($sql);

if (!$result) {
    die("❌ SQL Error: " . $conn->error);
}
?>

<div class="container mt-4">
    <div class="mb-3">
        <a href="dashboard.php" class="btn fw-bold btn-alt">⬅ Back to Dashboard</a>
    </div>

    <div class="card shadow p-4 rounded-4 border-0" style="background-color: #ebdbc0;">
        <h3 class="text-center mb-4" style="color:#6f4e37;">📦 All User Orders</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center custom-table">
                <thead>
                    <tr style="background-color:#6f4e37; color:#fff;">
                        <th>ID</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Paid</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php $statusClass = strtolower('status-' . $row['status']); ?>
                        <tr class="<?= $statusClass ?>">
                            <form method="POST" action="view_orders.php">
                                <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= nl2br(htmlspecialchars($row['items'])) ?></td>
                                <td><strong>Rs. <?= number_format($row['total']) ?></strong></td>
                                <td><?= htmlspecialchars($row['payment_method']) ?></td>
                                <td>
                                    <input type="checkbox" name="paid" <?= $row['paid'] ? 'checked' : '' ?>>
                                </td>
                                <td>
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Delivered" <?= $row['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                        <option value="Cancelled" <?= $row['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                </td>
                                <td><?= date("d M Y, h:i A", strtotime($row['order_date'])) ?></td>
                                <td>
                                    <button type="submit" class="action-btn edit-btn">💾 Update</button>
                                </td>
                            </form>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center">No orders yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    body { background-color: #f5e8d0; }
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
    }
    .custom-table th, .custom-table td {
        background-color: #f8f1e4;
        color: #6f4e37;
    }
    .status-pending { background-color:#6f4e37 !important; }
    .status-delivered { background-color: #28a745 !important; }
    .status-cancelled { background-color: #dc3545 !important; }
    .action-btn { padding: 6px 15px; border-radius: 30px; font-weight: bold; }
    .edit-btn { background: #deb887; color: white; border: none; }
</style>

<?php include 'admin_footer.php'; ?>
