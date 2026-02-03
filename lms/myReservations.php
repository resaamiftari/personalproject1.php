<?php
include 'includes/db.php';
include 'includes/session.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Get user's reservations
$query = "SELECT r.book_id, r.user_id, r.status, b.title, b.author, b.category, u.emri 
          FROM reservations r 
          JOIN books b ON r.book_id = b.id 
          JOIN users u ON r.user_id = u.id 
          WHERE r.user_id = ? 
          ORDER BY r.status DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$reservations = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }
}
$stmt->close();

$message = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : '';
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations - Library Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <h1>📚 Library Management System</h1>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="books.php">Books</a>
            <a href="myReservations.php">My Reservations</a>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['emri']); ?></span>
                <form method="POST" action="logout.php" style="display: inline;">
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1>My Reservations</h1>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <a href="books.php" class="btn btn-secondary" style="margin-bottom: 1rem;">← Back to Books</a>

        <div class="table-container">
            <?php if (empty($reservations)): ?>
                <div class="empty-state">
                    <h3>No reservations yet</h3>
                    <p>Visit the books section to reserve a book.</p>
                    <a href="books.php" class="btn btn-primary">Browse Books</a>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $reservation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($reservation['title']); ?></td>
                                <td><?php echo htmlspecialchars($reservation['author']); ?></td>
                                <td><?php echo htmlspecialchars($reservation['category']); ?></td>
                                <td>
                                    <span style="padding: 0.3rem 0.8rem; border-radius: 20px; font-weight: bold;
                                        <?php 
                                            if ($reservation['status'] == 'pending') {
                                                echo 'background-color: #fff3cd; color: #856404;';
                                            } elseif ($reservation['status'] == 'approved') {
                                                echo 'background-color: #d4edda; color: #155724;';
                                            } elseif ($reservation['status'] == 'returned') {
                                                echo 'background-color: #d1ecf1; color: #0c5460;';
                                            }
                                        ?>">
                                        <?php echo ucfirst($reservation['status']); ?>
                                    </span>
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
