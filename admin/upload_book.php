<?php
include 'auth_check.php';
include 'db_config.php';
include 'admin_header.php';

$success = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title       = $_POST['title'];
    $author      = $_POST['author'];
    $description = $_POST['description'];
    $format      = $_POST['format'];
    $category    = $_POST['category'];
    $price       = $_POST['price'];
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    $pdf_path = null;
    $image_path = null;

    // ✅ PDF Upload
    if ($format === "PDF" && !empty($_FILES['pdf_file']['name'])) {
        $pdf_file = time() . "_" . basename($_FILES['pdf_file']['name']);
        $pdf_target_dir = __DIR__ . "/../uploads/pdfs/";

        if (!is_dir($pdf_target_dir)) {
            mkdir($pdf_target_dir, 0777, true);
        }

        $pdf_target = $pdf_target_dir . $pdf_file;

        if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $pdf_target)) {
            // Store relative path from root
            $pdf_path = "uploads/pdfs/" . $pdf_file;
        } else {
            die("❌ Failed to upload PDF.");
        }
    }

    // ✅ Image Upload
    if (!empty($_FILES['image']['name'])) {
        $upload_dir = __DIR__ . '/../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $image_file = time() . "_" . basename($_FILES['image']['name']);
        $image_path = "uploads/" . $image_file;
        $full_image_path = $upload_dir . $image_file;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $full_image_path)) {
            die("❌ Failed to upload image.");
        }
    }

    // ✅ Insert Book into DB
    $stmt = $conn->prepare("INSERT INTO books (title, author, description, format, category, price, pdf_path, image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssdssi", 
        $title, 
        $author, 
        $description, 
        $format, 
        $category, 
        $price, 
        $pdf_path, 
        $image_path, 
        $is_featured
    );
    $stmt->execute();

    $success = "✅ Book uploaded successfully!";
}
?>


<div class="container mt-4">
    <div class="mb-3">
        <a href="dashboard.php" class="btn fw-bold btn-alt">⬅ Back to Dashboard</a>
    </div>

    <div class="card shadow p-4 rounded-4 border-0" style="background-color: #ebdbc0ff;">
        <h3 class="text-center mb-4" style="color:#6f4e37;">📘 Upload New Book</h3>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success rounded-3"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Author</label>
                    <input type="text" name="author" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Format</label>
                    <select name="format" class="form-select" required>
                        <option value="PDF">PDF</option>
                        <option value="CD">CD</option>
                        <option value="Hard Copy">Hard Copy</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="Novel">Novel</option>
                        <option value="Comics">Comics</option>
                        <option value="History">History</option>
                        <option value="Poetry">Poetry</option>
                        <option value="General Knowledge">General Knowledge</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Price (PKR)</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Book Cover Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">PDF File (only if format is PDF)</label>
                    <input type="file" name="pdf_file" class="form-control" accept=".pdf">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured">
                        <label class="form-check-label" for="is_featured">📌 Mark this book as Featured</label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-custom w-100">📤 Upload Book</button>
                </div>
            </div>
        </form>
    </div>
</div>



<style>
  body {
    background-color: #f5e8d0;
  }
  .input-custom {
    border-radius: 12px;
    border: none;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    background-color: #f8f1e4;
    color: #6f4e37;
  }
  .input-custom:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(111,78,55,0.3);
  }
  .btn-custom {
    background-color:#6f4e37; 
    color:#fff; 
    border:none; 
    border-radius:12px; 
    transition:0.3s;
  }
  .btn-custom:hover {
    background-color: #A0522D;
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.25);
  }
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
</style>

<?php include 'admin_footer.php'; ?>
