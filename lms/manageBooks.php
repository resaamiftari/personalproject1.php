<?php
include 'includes/db.php';
include 'includes/session.php';

requireAdmin();

// Get all books
$query = "SELECT id, title, author, category, published_year, image FROM books ORDER BY title ASC";
$result = $conn->query($query);
$books = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
}

$message = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books - Library Management System</title>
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
        <h1>Manage Books</h1>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <a href="addBook.php" class="btn btn-success" style="margin-bottom: 1rem;">➕ Add New Book</a>

        <div class="table-container">
            <?php if (empty($books)): ?>
                <div class="empty-state">
                    <h3>No books in the library yet</h3>
                    <a href="addBook.php" class="btn btn-primary">Add First Book</a>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Year</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                <td><?php echo htmlspecialchars($book['category']); ?></td>
                                <td><?php echo htmlspecialchars($book['published_year']); ?></td>
                                <td>
                                    <?php if ($book['image'] && file_exists('uploads/' . $book['image'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                                    <?php else: ?>
                                        <span style="color: #999;">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="editBook.php?id=<?php echo $book['id']; ?>" class="btn btn-warning btn-small">Edit</a>
                                        <a href="deleteBook.php?id=<?php echo $book['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Are you sure you want to delete this book?');">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
