<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_email']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit();
}

// ✅ Get user_id
$email = mysqli_real_escape_string($conn, $_SESSION['user_email']);
$user_result = mysqli_query($conn, "SELECT id FROM accounts WHERE email = '$email' LIMIT 1");
if (!$user_result || mysqli_num_rows($user_result) == 0) {
    die("❌ Unable to find user ID.");
}
$user_data = mysqli_fetch_assoc($user_result);
$user_id = $user_data['id'];

// ✅ Get topic_id from URL
$topic_id = isset($_GET['topic_id']) ? intval($_GET['topic_id']) : 0;
$topic_query = mysqli_query($conn, "SELECT * FROM essay_topics WHERE id = $topic_id LIMIT 1");
$topic = mysqli_fetch_assoc($topic_query);

if (!$topic) {
    die("Invalid essay topic.");
}

// ✅ Check if essay timer already started
$timer_query = mysqli_query($conn, "
    SELECT * FROM essay_timer_logs 
    WHERE user_id = $user_id AND competition_id = $topic_id LIMIT 1
");

if (!$timer_query) {
    die("❌ Timer query failed: " . mysqli_error($conn));
}

$timer = mysqli_fetch_assoc($timer_query);

if (!$timer) {
    $start_time = date('Y-m-d H:i:s');
    mysqli_query($conn, "
        INSERT INTO essay_timer_logs (user_id, competition_id, start_time) 
        VALUES ($user_id, $topic_id, '$start_time')
    ");
    $remaining_seconds = 3 * 60 * 60;
} else {
    $start_time = strtotime($timer['start_time']);
    $now = time();
    $elapsed = $now - $start_time;
    $remaining_seconds = max(0, (3 * 60 * 60) - $elapsed);
}

$time_expired = $remaining_seconds <= 0;

// ✅ File Upload Handler
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$time_expired && isset($_FILES['essay'])) {
    $file = $_FILES['essay']['name'];
    $tmp = $_FILES['essay']['tmp_name'];
    $folder = realpath('.') . "/essays/";

    if (!is_dir($folder)) mkdir($folder, 0777, true);

    $path = $folder . "/" . time() . "_" . basename($file);

    if (move_uploaded_file($tmp, $path)) {
        $relative_path = "essays/" . basename($path);
        $submitted_at = date('Y-m-d H:i:s');
        mysqli_query($conn, "
            INSERT INTO submissions (user_id, topic_id, file, submitted_at, status) 
            VALUES ($user_id, $topic_id, '$relative_path', '$submitted_at', 'Pending')
        ");
        $msg = "✅ Essay submitted successfully!";
    } else {
        $msg = "❌ Failed to upload essay.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Essay Submission - EBook</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background-color: #f0e6d2;
      color: #3d2b1f;
      font-family: 'Georgia', serif;
    }
    .container-box {
      max-width: 700px;
      margin: 50px auto;
      background: #fffdf7;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }
    h2 {
      color: #d4af37;
      text-align: center;
      margin-bottom: 20px;
    }
    #timer {
      font-weight: bold;
      font-size: 18px;
      color: #a10000;
      text-align: center;
      margin-bottom: 20px;
    }
    .message {
      margin-top: 15px;
      padding: 12px;
      border-radius: 8px;
      font-weight: bold;
    }
    .success { background: #e6ffe6; color: #2d7a2d; }
    .error { background: #ffe6e6; color: #a10000; }
    form {
      margin-top: 20px;
    }
    input[type="file"] {
      display: block;
      margin-bottom: 20px;
      font-size: 15px;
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
    /* Footer */
    .footer {
      background-color: #3e2723; 
      color: #deb887;
      padding: 40px 0;
      margin-top: 50px;
    }
    .footer a { color: #deb887; text-decoration: none; }
    .footer a:hover { text-decoration: underline; }
    .social-icons a {
      font-size: 20px;
      margin-right: 15px;
      color: #deb887;
    }
    .social-icons a:hover { color: #fff; }
  </style>
</head>
<body>

<!-- ✅ Navbar -->
<nav class="navbar" style="background-color: #3d2b1f; padding: 14px 30px;">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a class="navbar-brand fw-bold me-4" href="index.php" style="font-size: 28px; color: #d4af37;">
      📚 <span style="color:#fff;">E</span>BOOK
    </a>
    <div class="d-flex align-items-center gap-4 flex-grow-1 justify-content-center">
      <a class="nav-link text-light px-2" href="index.php">Home</a>
      <a class="nav-link text-light px-2" href="about.php">About</a>
      <a class="nav-link text-light px-2" href="books.php">Books</a>
      <a class="nav-link text-light px-2" href="competitions.php">Competitions</a>
      <a class="nav-link text-light px-2" href="contact.php">Contact</a>
      <a class="nav-link text-light px-2" href="register.php">Login</a>
    </div>
    <div>
      <a href="cart.php" class="d-inline-flex justify-content-center align-items-center"
         style="width: 40px; height: 40px; border-radius: 50%; background-color: #deb887; color: #6f4e37; font-size: 18px;">
        <i class="fas fa-shopping-cart"></i>
      </a>
    </div>
  </div>
</nav>

<!-- 🔹 Back Button (with margin top added) -->
<div class="mb-3" style="margin-top:25px; text-align:left; padding-left:20px;">
  <a href="competitions.php" class="btn fw-bold btn-alt">
    ⬅ Back to Competitions
  </a>
</div>

<!-- ✅ Main Box -->
<div class="container-box">
  <h2>📝 Essay Topic</h2>
  <p class="text-center"><strong><?= htmlspecialchars($topic['title']) ?></strong></p>
  <p class="text-muted text-center">You have <b>3 hours</b> to upload your essay after starting.</p>
  <div id="timer"></div>

  <?php if ($msg): ?>
    <div class="message <?= str_starts_with($msg, '✅') ? 'success' : 'error' ?>"><?= $msg ?></div>
  <?php endif; ?>

  <?php if (!$time_expired): ?>
    <form method="POST" enctype="multipart/form-data">
      <label><strong>Upload Essay File:</strong></label>
      <input type="file" name="essay" required>
      <button type="submit" id="submit-btn">📤 Submit Essay</button>
    </form>
  <?php else: ?>
    <p class="error text-center">⏰ Time expired. You can no longer submit your essay.</p>
  <?php endif; ?>
</div>

<!-- ✅ Footer -->
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <h5>About EBook</h5>
        <p>EBook is your gateway to knowledge. Read, compete and grow with a community of readers.</p>
      </div>
      <div class="col-md-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php">Home</a></li>
          <li><a href="books.php">Browse Books</a></li>
          <li><a href="competitions.php">Competitions</a></li>
          <li><a href="login.php">Login</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h5>Contact Us</h5>
        <p>Email: support@ebook.com</p>
        <p>Phone: +123-456-7890</p>
        <div class="social-icons mt-3">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>
    <hr style="border-color: rgba(222,184,135, 0.4);">
    <div class="text-center">
      <small>&copy; 2025 EBook. All rights reserved.</small>
    </div>
  </div>
</footer>

<script>
  let remaining = <?php echo $remaining_seconds; ?>;
  function formatTime(seconds) {
    const hrs = Math.floor(seconds / 3600);
    const mins = Math.floor((seconds % 3600) / 60);
    const secs = seconds % 60;
    return `${hrs.toString().padStart(2,'0')}:${mins.toString().padStart(2,'0')}:${secs.toString().padStart(2,'0')}`;
  }
  function updateTimer() {
    if (remaining <= 0) {
      document.getElementById("timer").innerHTML = "⛔ Time is over!";
      document.getElementById("submit-btn").disabled = true;
    } else {
      document.getElementById("timer").innerHTML = "⏳ Time Left: " + formatTime(remaining);
      remaining--;
      setTimeout(updateTimer, 1000);
    }
  }
  window.onload = updateTimer;
</script>

</body>
</html>
