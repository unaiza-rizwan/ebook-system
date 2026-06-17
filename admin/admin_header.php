<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Online E-Book System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .custom-navbar {
            background-color: #5c4033 !important;
        }
        .navbar-brand {
            color: #fff5e1 !important;
        }
        /* Logout button styles */
        .navbar .btn-outline-light {
            color: #fff5e1 !important;
            border-color: #fff5e1 !important;
        }
        .navbar .btn-outline-light:hover {
            background-color: #3b2f2f !important;
            color: #fff5e1 !important;
            border-color: #795454ff !important;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar px-4">
  <a class="navbar-brand" href="dashboard.php">📚 Admin Panel</a>
  <div class="ms-auto">
    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>
