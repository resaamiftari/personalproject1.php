<?php
include 'includes/db.php';
include 'includes/session.php';

requireLogin();

// Get all books
$query = "SELECT id, title, author, category, published_year, image FROM books ORDER BY title ASC";
$result = $conn->query($query);
$books = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
}

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $query = "SELECT id, title, author, category, published_year, image FROM books 
              WHERE title LIKE '%$search%' OR author LIKE '%$search%' OR category LIKE '%$search%'
              ORDER BY title ASC";
    $result = $conn->query($query);
    $books = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $books[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books - Library Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <h1>📚 Library Management System</h1>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="books.php">Books</a>
            <?php if (isAdmin()): ?>
                <a href="manageBooks.php">Manage Books</a>
                <a href="manageReservations.php">Manage Reservations</a>
            <?php else: ?>
                <a href="myReservations.php">My Reservations</a>
            <?php endif; ?>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['emri']); ?></span>
                <?php if (isAdmin()): ?>
                    <span class="admin-badge">ADMIN</span>
                <?php endif; ?>
                <form method="POST" action="logout.php" style="display: inline;">
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1>Books Library</h1>

        <div class="search-bar">
            <form method="GET" action="" style="width: 100%; display: flex; gap: 1rem;">
                <input type="text" name="search" placeholder="Search by title, author, or category..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="books.php" class="btn btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (empty($books)): ?>
            <div class="empty-state">
                <h3>No books found</h3>
                <p>Try adjusting your search or check back later.</p>
            </div>
        <?php else: ?>
            <div class="books-grid">
                <?php foreach ($books as $book): ?>
                    <div class="book-card">
                        <div class="book-image">
                            <?php if ($book['image'] && file_exists('uploads/' . $book['image'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background-color: #ddd;">
                                    <span>No Image</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="book-info">
                            <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                            <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
                            <p><strong>Year:</strong> <?php echo htmlspecialchars($book['published_year']); ?></p>
                            <span class="book-category"><?php echo htmlspecialchars($book['category']); ?></span>
                            <div class="book-actions">
                                <a href="reserveBook.php?book_id=<?php echo $book['id']; ?>" class="btn btn-success btn-small">Reserve</a>
                                <?php if (isAdmin()): ?>
                                    <a href="editBook.php?id=<?php echo $book['id']; ?>" class="btn btn-warning btn-small">Edit</a>
                                    <a href="deleteBook.php?id=<?php echo $book['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Are you sure?');">Delete</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
