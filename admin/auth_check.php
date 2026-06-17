<?php
session_start();


if (!isset($_SESSION['user_email']) || $_SESSION['role_id'] != 1) {
    header("Location: ../login.php");
    exit();
}
?>
