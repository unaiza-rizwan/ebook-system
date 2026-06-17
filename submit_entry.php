<?php
session_start();
include 'db_config.php';

// ✅ Redirect if not a logged-in user
if (!isset($_SESSION['user_email']) || $_SESSION['role_id'] != 2) {
  header("Location: login.php");
  exit();
}

// ✅ Get user_id using email
$email = mysqli_real_escape_string($conn, $_SESSION['user_email']);
$res = mysqli_query($conn, "SELECT id FROM accounts WHERE email = '$email'");
$user = mysqli_fetch_assoc($res);
$user_id = $user['id'] ?? 0;

$topic_id = 2; // Story writing topic_id

// ✅ Check if already submitted
$already = mysqli_query($conn, "SELECT id FROM submissions WHERE user_id = $user_id AND topic_id = $topic_id");
if (mysqli_num_rows($already) > 0) {
  $_SESSION['upload_msg'] = "❌ You have already submitted your story.";
  header("Location: competitions.php");
  exit;
}

// ✅ Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['story_pdf'])) {
  $file = $_FILES['story_pdf']['name'];
  $tmp = $_FILES['story_pdf']['tmp_name'];
  $folder = "/essays/";

  if (!is_dir($folder)) mkdir($folder, 0777, true);

  $filename = time() . "_" . basename($file);
  $path = $folder . $filename;

  if (move_uploaded_file($tmp, $path)) {
    $submitted_at = date('Y-m-d H:i:s');
    mysqli_query($conn, "INSERT INTO submissions (user_id, topic_id, file, submitted_at, status)
                         VALUES ($user_id, $topic_id, '$path', '$submitted_at', 'Pending')");
    $_SESSION['upload_msg'] = "✅ Story uploaded successfully!";
  } else {
    $_SESSION['upload_msg'] = "❌ Failed to upload your story.";
  }

  header("Location: competitions.php");
  exit;
}
?>


<!DOCTYPE html>
<html>
<head>
  <title>Upload Story</title>
  <style>
    body {
      background-color: #fefaf3;
      font-family: 'Segoe UI', sans-serif;
      padding: 40px;
      color: #3d2b1f;
    }
    h2 {
      color: #d4af37;
    }
    .upload-box {
      background: #fffdf7;
      padding: 30px;
      border: 1px solid #e3d9c5;
      border-radius: 10px;
      max-width: 500px;
    }
    input[type="file"] {
      margin-bottom: 20px;
    }
    button {
      background-color: #3d2b1f;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      font-size: 16px;
    }
    .message {
      margin-top: 20px;
      font-weight: bold;
    }
    .success { color: green; }
    .error { color: red; }
    a {
      display: inline-block;
      margin-top: 20px;
      color: #3d2b1f;
    }
  </style>
</head>
<body>

  <h2>📖 Upload Your Story</h2>

  <div class="upload-box">
    <form method="POST" enctype="multipart/form-data">
      <label><strong>Select PDF file:</strong></label><br>
      <input type="file" name="story_pdf" accept="application/pdf" required><br>
      <button type="submit">Submit Story</button>
    </form>

    <?php if ($msg): ?>
      <p class="message <?= str_starts_with($msg, '✅') ? 'success' : 'error' ?>"><?= $msg ?></p>
    <?php endif; ?>

    <a href="competitions.php">← Back to Competitions</a>
  </div>

</body>
</html>
