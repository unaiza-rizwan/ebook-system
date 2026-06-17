<?php
session_start();
if (!isset($_SESSION['user_email']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit;
}

include 'db_config.php';

// ✅ Fetch counts from DB
$total_books       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM books"))['total'];
$total_users       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM winners"))['total'];
$total_orders      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))['total'];
$total_dealers     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM dealers"))['total'];
$total_topics      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM essay_topics"))['total'];
$total_submissions = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM submissions"))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fdf6ec; /* Cream theme */
      margin: 0;
    }

    /* Header */
    .header {
      width: 100%;
      height: 60px;
      background: #6f4e37;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 1000;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 60px;
      left: 0;
      height: calc(100vh - 60px);
      width: 240px;
      background: #6f4e37;
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .sidebar .menu { padding: 20px 15px; overflow-y: auto; }
    .sidebar a {
      display: block;
      padding: 12px 15px;
      margin: 6px 0;
      color: #f8e5d0;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    .sidebar a:hover { background: #A0522D; color: #fff; padding-left: 20px; }
    .sidebar a.active { background: #8B4513; color: #fff; }

    /* Sidebar Footer */
    .sidebar-footer {
      background: #5c4033;
      padding: 12px;
      text-align: center;
      font-size: 14px;
      color: #f8e5d0;
    }

    /* Content */
    .content {
      margin-left: 240px;
      padding: 80px 20px 60px;
    }

    /* Dashboard Cards */
    .dashboard-card {
      border-radius: 16px;
      padding: 25px;
      text-align: center;
      color: #fff;
      transition: 0.3s;
      height: 170px;
    }
    .dashboard-card:hover {
      transform: translateY(-5px) scale(1.02);
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .dashboard-card h3 { font-size: 22px; margin-bottom: 15px; }
    .dashboard-card .count { font-size: 32px; font-weight: bold; }

    .bg-brown { background: #6f4e37; }
    .bg-light-brown { background: #A0522D; }
    .bg-dark-brown { background: #8B4513; }
    .bg-coffee { background: #5c4033; }

    /* Footer */
    .footer {
      width: 100%;
      height: 50px;
      background: #6f4e37;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      position: fixed;
      bottom: 0;
      left: 0;
      z-index: 1000;
    }
  </style>
</head>
<body>

<!-- Header -->
<div class="header">
  <h4>📊 Admin Dashboard</h4>
  <div>
    <span>Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
    <a href="logout.php" class="btn btn-sm btn-light ms-3">Logout</a>
  </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
  <div class="menu">
    <a href="dashboard.php" class="active"><i class="bi bi-house-door"></i> Home</a>
    <a href="upload_book.php"><i class="bi bi-book"></i> Upload Book</a>
    <a href="view_book.php"><i class="bi bi-journal"></i> View Books</a>
    <a href="essay_topics.php"><i class="bi bi-pencil"></i> Essay Topics</a>
    <a href="add_competition.php"><i class="bi bi-plus-circle"></i> Add Competition</a>
    <a href="submissions.php"><i class="bi bi-inbox"></i> Submissions</a>
    <a href="view_orders.php"><i class="bi bi-receipt"></i> Orders</a>
    <a href="manage_users.php"><i class="bi bi-people"></i> Users</a>
    <a href="manage_dealers.php"><i class="bi bi-box-seam"></i> Dealers</a>
  </div>
  <div class="sidebar-footer">
    © <?= date("Y") ?> EBook System
  </div>
</div>

<!-- Content -->
<div class="content">
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="dashboard-card bg-brown">
        <h3>📘 Books</h3>
        <div class="count"><?= $total_books ?></div>
        <a href="view_book.php" class="text-white text-decoration-none">Manage Books</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card bg-light-brown">
        <h3>📝 Essay Topics</h3>
        <div class="count"><?= $total_topics ?></div>
        <a href="essay_topics.php" class="text-white text-decoration-none">Manage Topics</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card bg-dark-brown">
        <h3>📩 Submissions</h3>
        <div class="count"><?= $total_submissions ?></div>
        <a href="submissions.php" class="text-white text-decoration-none">View Submissions</a>
      </div>
      
    </div>
    <div class="col-md-4">
      <div class="dashboard-card bg-coffee">
        <h3>👥 Users</h3>
        <div class="count"><?= $total_users ?></div>
        <a href="manage_users.php" class="text-white text-decoration-none">Manage Users</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card bg-light-brown">
        <h3>📦 Dealers</h3>
        <div class="count"><?= $total_dealers ?></div>
        <a href="manage_dealers.php" class="text-white text-decoration-none">Manage Dealers</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="dashboard-card bg-brown">
        <h3>🧾 Orders</h3>
        <div class="count"><?= $total_orders ?></div>
        <a href="view_orders.php" class="text-white text-decoration-none">View Orders</a>
      </div>
    </div>
  </div>

    <!-- Charts Row -->
  <div class="row mt-4">
    <!-- Bar Chart -->
    <div class="col-md-6">
      <div class="card p-3 h-100">
        <h5 class="text-center fw-bold mb-3">📊 Statistics Overview</h5>
        <canvas id="statsChart" height="200"></canvas>
      </div>
    </div>

    <!-- Pie Chart -->
    <div class="col-md-6">
      <div class="card p-3 h-100">
        <h5 class="text-center fw-bold mb-3">🍩 Data Distribution</h5>
        <canvas id="pieChart" height="200"></canvas>
      </div>
    </div>
  </div>

<!-- Footer -->
<div class="footer">
  © <?= date("Y") ?> EBook System - All Rights Reserved
</div>
<!-- Scripts -->
<script>
  // Bar Chart
  const ctx = document.getElementById('statsChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [{
        label: 'Orders',
        data: [12, 19, 3, 5, 2, 3],
        backgroundColor: ['#6f4e37', '#8d6e63', '#a1887f', '#d7ccc8', '#bcaaa4', '#795548']
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { labels: { color: '#444', font: { size: 13, weight: 'bold' } } } },
      scales: { y: { beginAtZero: true, ticks: { color: '#444' } }, x: { ticks: { color: '#444' } } }
    }
  });

  // Pie Chart
  const ctx2 = document.getElementById('pieChart').getContext('2d');
  new Chart(ctx2, {
    type: 'pie',
    data: {
      labels: ['Completed', 'Pending', 'Failed'],
      datasets: [{
        data: [60, 25, 15],
        backgroundColor: ['#6f4e37', '#d7ccc8', '#bcaaa4']
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'bottom', labels: { color: '#444', font: { size: 13, weight: 'bold' } } } }
    }
  });
</script>




</body>
</html>
