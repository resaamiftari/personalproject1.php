<?php
include 'includes/db.php';
include 'includes/session.php';

requireLogin();

$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
$user_id = $_SESSION['user_id'];

if ($book_id == 0) {
    header("Location: books.php");
    exit();
}

// Check if book exists
$query = "SELECT id, title FROM books WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: books.php");
    exit();
}

$book = $result->fetch_assoc();
$stmt->close();

// Check if user already reserved this book
$check_query = "SELECT id FROM reservations WHERE book_id = ? AND user_id = ? AND status != 'returned'";
$stmt = $conn->prepare($check_query);
$stmt->bind_param("ii", $book_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    header("Location: books.php?error=You already have an active reservation for this book");
    exit();
}
$stmt->close();

// Insert reservation
$status = 'pending';
$insert_query = "INSERT INTO reservations (book_id, user_id, status) VALUES (?, ?, ?)";
$stmt = $conn->prepare($insert_query);
$stmt->bind_param("iis", $book_id, $user_id, $status);

if ($stmt->execute()) {
    header("Location: myReservations.php?message=Book reserved successfully");
} else {
    header("Location: books.php?error=Failed to reserve book");
}
$stmt->close();
?>
