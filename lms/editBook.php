<?php
include 'includes/db.php';
include 'includes/session.php';

requireAdmin();

$error = '';
$success = '';
$book_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($book_id == 0) {
    header("Location: manageBooks.php");
    exit();
}

// Get book details
$query = "SELECT id, title, author, category, published_year, image FROM books WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: manageBooks.php");
    exit();
}

$book = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $author = isset($_POST['author']) ? trim($_POST['author']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $published_year = isset($_POST['published_year']) ? trim($_POST['published_year']) : '';
    $image = $book['image'];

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
                // Delete old image
                if (!empty($book['image']) && file_exists('uploads/' . $book['image'])) {
                    unlink('uploads/' . $book['image']);
                }
                $image = 'book_' . time() . '.' . $file_ext;
                if (!move_uploaded_file($file_tmp, 'uploads/' . $image)) {
                    $error = 'Failed to upload image!';
                    $image = $book['image'];
                }
            }
        }

        if (empty($error)) {
            $query = "UPDATE books SET title = ?, author = ?, category = ?, published_year = ?, image = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sssssi", $title, $author, $category, $published_year, $image, $book_id);

            if ($stmt->execute()) {
                $success = 'Book updated successfully!';
                // Update book variable
                $book['title'] = $title;
                $book['author'] = $author;
                $book['category'] = $category;
                $book['published_year'] = $published_year;
                $book['image'] = $image;
            } else {
                $error = 'Failed to update book!';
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
    <title>Edit Book - Library Management System</title>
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
            <h2>Edit Book</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Book Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($book['category']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="published_year">Published Year</label>
                    <input type="number" id="published_year" name="published_year" min="1900" max="2100" value="<?php echo htmlspecialchars($book['published_year']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="image">Book Cover Image</label>
                    <?php if (!empty($book['image']) && file_exists('uploads/' . $book['image'])): ?>
                        <div style="margin-bottom: 1rem;">
                            <p>Current Image:</p>
                            <img src="uploads/<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>" style="max-width: 150px; border-radius: 5px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small>Optional: JPG, PNG, GIF (Max 5MB) - Leave empty to keep current image</small>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Book</button>
                <a href="manageBooks.php" class="btn btn-secondary" style="width: 100%; text-align: center; margin-top: 1rem;">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
