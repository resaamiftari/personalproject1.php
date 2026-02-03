<?php
include 'includes/db.php';
include 'includes/session.php';

requireLogin();

// Get statistics
$users_count = 0;
$books_count = 0;
$reservations_count = 0;
$my_reservations_count = 0;

// Count users
$result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($result) {
    $row = $result->fetch_assoc();
    $users_count = $row['count'];
}

// Count books
$result = $conn->query("SELECT COUNT(*) as count FROM books");
if ($result) {
    $row = $result->fetch_assoc();
    $books_count = $row['count'];
}

// Count reservations
$result = $conn->query("SELECT COUNT(*) as count FROM reservations");
if ($result) {
    $row = $result->fetch_assoc();
    $reservations_count = $row['count'];
}

// Count user's own reservations
$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE user_id = '$user_id'");
if ($result) {
    $row = $result->fetch_assoc();
    $my_reservations_count = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Library Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <h1>📚 Library Management System</h1>
        <div class="nav-links">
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
        <div class="dashboard-header">
            <h2>Welcome to Library Management System</h2>
            <p>Manage books and reservations efficiently</p>
        </div>

        <div class="cards-grid">
            <div class="card">
                <h3>📚 Total Books</h3>
                <div class="card-number"><?php echo $books_count; ?></div>
                <a href="books.php" class="btn btn-primary btn-small">View Books</a>
            </div>

            <div class="card">
                <h3>📋 Total Reservations</h3>
                <div class="card-number"><?php echo $reservations_count; ?></div>
                <?php if (isAdmin()): ?>
                    <a href="manageReservations.php" class="btn btn-primary btn-small">Manage</a>
                <?php else: ?>
                    <a href="myReservations.php" class="btn btn-primary btn-small">My Reservations</a>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3>👥 Total Users</h3>
                <div class="card-number"><?php echo $users_count; ?></div>
                <p>Registered users</p>
            </div>

            <?php if (!isAdmin()): ?>
            <div class="card">
                <h3>🔖 My Reservations</h3>
                <div class="card-number"><?php echo $my_reservations_count; ?></div>
                <a href="myReservations.php" class="btn btn-primary btn-small">View</a>
            </div>
            <?php endif; ?>
        </div>

        <div class="table-container">
            <h2>Quick Stats</h2>
            <table>
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Total Books Available</td>
                        <td><?php echo $books_count; ?></td>
                    </tr>
                    <tr>
                        <td>Total Reservations</td>
                        <td><?php echo $reservations_count; ?></td>
                    </tr>
                    <tr>
                        <td>Registered Users</td>
                        <td><?php echo $users_count; ?></td>
                    </tr>
                    <tr>
                        <td>Your Account Type</td>
                        <td><?php echo isAdmin() ? 'Administrator' : 'Regular User'; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <?php if (isAdmin()): ?>
        <div class="table-container">
            <h2>Admin Actions</h2>
            <div class="cards-grid">
                <div class="card">
                    <h3>➕ Add New Book</h3>
                    <p>Add a new book to the library</p>
                    <a href="addBook.php" class="btn btn-success">Add Book</a>
                </div>
                <div class="card">
                    <h3>📚 Manage Books</h3>
                    <p>Edit or delete existing books</p>
                    <a href="manageBooks.php" class="btn btn-warning">Manage</a>
                </div>
                <div class="card">
                    <h3>🔍 Manage Reservations</h3>
                    <p>View and manage user reservations</p>
                    <a href="manageReservations.php" class="btn btn-primary">Manage</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
