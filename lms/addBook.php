<?php
include 'includes/db.php';
include 'includes/session.php';

requireAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $author = isset($_POST['author']) ? trim($_POST['author']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $published_year = isset($_POST['published_year']) ? trim($_POST['published_year']) : '';
    $image = '';

    // Validation
    if (empty($title) || empty($author) || empty($category) || empty($published_year)) {
        $error = 'All fields are required!';
    } else {
        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $file_name = $_FILES['image']['name'];
            $file_tmp = $_FILES['image']['tmp_name'];
            $file_size = $_FILES['image']['size'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            // Check file extension
            $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');
            if (!in_array($file_ext, $allowed_ext)) {
                $error = 'Only image files are allowed (jpg, jpeg, png, gif)!';
            } elseif ($file_size > 5000000) { // 5MB
                $error = 'File size must be less than 5MB!';
            } else {
                $image = 'book_' . time() . '.' . $file_ext;
                if (!move_uploaded_file($file_tmp, 'uploads/' . $image)) {
                    $error = 'Failed to upload image!';
                }
            }
        }

        if (empty($error)) {
            $query = "INSERT INTO books (title, author, category, published_year, image) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sssss", $title, $author, $category, $published_year, $image);

            if ($stmt->execute()) {
                $success = 'Book added successfully!';
                $title = $author = $category = $published_year = '';
            } else {
                $error = 'Failed to add book!';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book - Library Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <h1>📚 Library Management System</h1>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="books.php">Books</a>
            <a href="manageBooks.php">Manage Books</a>
            <a href="manageReservations.php">Manage Reservations</a>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['emri']); ?></span>
                <span class="admin-badge">ADMIN</span>
                <form method="POST" action="logout.php" style="display: inline;">
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h2>Add New Book</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Book Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($author ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($category ?? ''); ?>" placeholder="e.g., Fiction, Science, History" required>
                </div>

                <div class="form-group">
                    <label for="published_year">Published Year</label>
                    <input type="number" id="published_year" name="published_year" min="1900" max="2100" value="<?php echo htmlspecialchars($published_year ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="image">Book Cover Image</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small>Optional: JPG, PNG, GIF (Max 5MB)</small>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Add Book</button>
                <a href="manageBooks.php" class="btn btn-secondary" style="width: 100%; text-align: center; margin-top: 1rem;">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
