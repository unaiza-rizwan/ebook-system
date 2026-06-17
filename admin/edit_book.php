<?php
include 'auth_check.php';
include 'db_config.php';
include 'admin_header.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('❌ Book ID not specified'); window.location='view_book.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$book = $conn->query("SELECT * FROM books WHERE id = $id")->fetch_assoc();

if (!$book) {
    echo "<script>alert('❌ Book not found'); window.location='view_book.php';</script>";
    exit;
}

$success = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title       = $_POST['title'];
    $author      = $_POST['author'];
    $description = $_POST['description'];
    $format      = $_POST['format'];
    $category    = $_POST['category'];
    $price       = $_POST['price'];
    $shipping    = $_POST['shipping'];
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    $image_path = $book['image'];

    // ✅ If new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $image_file = time() . "_" . basename($_FILES['image']['name']);
        $new_image_path = 'uploads/' . $image_file;
        $full_image_path = $upload_dir . $image_file;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $full_image_path)) {
            if ($book['image'] && file_exists("../" . $book['image'])) {
                unlink("../" . $book['image']);
            }
            $image_path = $new_image_path;
        }
    }

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, description=?, format=?, category=?, price=?, shipping_charge=?, is_featured=?, image=? WHERE id=?");
    $stmt->bind_param("sssssdissi", $title, $author, $description, $format, $category, $price, $shipping, $is_featured, $image_path, $id);
    $stmt->execute();

    $success = "✅ Book updated successfully!";
    $book = $conn->query("SELECT * FROM books WHERE id = $id")->fetch_assoc();
}
?>

<style>
    body {
        background-color: #f3e5d8;
        color: #4b3621;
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
    .card {
        background-color: #e9d5b7;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .form-label {
        font-weight: bold;
        color: #6f4e37;
    }
    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid #d2b48c;
        background-color: #fffaf3;
    }
    .btn-theme {
        background-color: #6f4e37;
        color: #fff5e1;
        border-radius: 25px;
        font-weight: bold;
        padding: 10px 18px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        border: none;
        text-decoration: none;
        display: inline-block;
    }
    .btn-theme:hover {
        background-color: #4b3621;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.25);
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border-radius: 10px;
        font-weight: bold;
    }
</style>

<div class="container-fluid mt-4">
    <!-- 🔹 Back Button -->
    <div class="mb-3">
        <a href="view_book.php" class="btn fw-bold btn-alt">⬅ Back to Book List</a>
    </div>

    <div class="container mt-4">
        <div class="card shadow p-4 rounded-4">
            <h3 class="mb-4 text-center" style="color:#6f4e37;">📝 Edit Book Details</h3>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success text-center"><?= $success ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($book['title']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($book['author']) ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($book['description']) ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Format</label>
                        <select name="format" class="form-select" required>
                            <?php foreach (['PDF', 'CD', 'Hard Copy'] as $fmt): ?>
                                <option value="<?= $fmt ?>" <?= $book['format'] === $fmt ? 'selected' : '' ?>><?= $fmt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            <?php foreach (['Novel', 'Comics', 'History', 'Poetry', 'General Knowledge'] as $cat): ?>
                                <option value="<?= $cat ?>" <?= $book['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Price (PKR)</label>
                        <input type="number" name="price" class="form-control" value="<?= $book['price'] ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Shipping Charge (PKR)</label>
                        <input type="number" name="shipping" class="form-control" value="<?= $book['shipping_charge'] ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Current Book Cover</label><br>
                        <?php if ($book['image'] && file_exists("../" . $book['image'])): ?>
                            <img src="../<?= $book['image'] ?>" alt="Current Cover" width="120" class="img-thumbnail mb-2 shadow-sm">
                        <?php else: ?>
                            <span class="text-muted">No image</span>
                        <?php endif; ?>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Upload New Image (optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" <?= $book['is_featured'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_featured">📌 Mark this book as Featured</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn-theme w-100">💾 Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
