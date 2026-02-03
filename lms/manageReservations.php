<?php
include 'includes/db.php';
include 'includes/session.php';

requireAdmin();

// Get all reservations
$query = "SELECT r.book_id, r.user_id, r.status, b.title, u.emri, u.email 
          FROM reservations r 
          JOIN books b ON r.book_id = b.id 
          JOIN users u ON r.user_id = u.id 
          ORDER BY r.status DESC, b.title ASC";
$result = $conn->query($query);
$reservations = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $book_id = isset($_POST['book_id']) ? intval($_POST['book_id']) : 0;
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $new_status = isset($_POST['status']) ? trim($_POST['status']) : '';

    if ($book_id > 0 && $user_id > 0 && in_array($new_status, ['pending', 'approved', 'returned'])) {
        $update_query = "UPDATE reservations SET status = ? WHERE book_id = ? AND user_id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sii", $new_status, $book_id, $user_id);
        $stmt->execute();
        $stmt->close();

        // Refresh page
        header("Location: manageReservations.php");
        exit();
    }
}

$message = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reservations - Library Management System</title>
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
        <h1>Manage Reservations</h1>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="table-container">
            <?php if (empty($reservations)): ?>
                <div class="empty-state">
                    <h3>No reservations yet</h3>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>User Name</th>
                            <th>User Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $reservation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($reservation['title']); ?></td>
                                <td><?php echo htmlspecialchars($reservation['emri']); ?></td>
                                <td><?php echo htmlspecialchars($reservation['email']); ?></td>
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
                                <td>
                                    <form method="POST" action="" style="display: flex; gap: 0.5rem;">
                                        <input type="hidden" name="book_id" value="<?php echo $reservation['book_id']; ?>">
                                        <input type="hidden" name="user_id" value="<?php echo $reservation['user_id']; ?>">
                                        <select name="status" onchange="this.form.submit()" style="padding: 0.5rem; border-radius: 5px;">
                                            <option value="">Change Status...</option>
                                            <option value="pending" <?php echo $reservation['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="approved" <?php echo $reservation['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                                            <option value="returned" <?php echo $reservation['status'] == 'returned' ? 'selected' : ''; ?>>Returned</option>
                                        </select>
                                        <button type="submit" name="action" value="update" style="display: none;"></button>
                                    </form>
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
