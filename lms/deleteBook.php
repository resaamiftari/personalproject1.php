<?php
include 'includes/db.php';
include 'includes/session.php';

requireAdmin();

$book_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($book_id == 0) {
    header("Location: manageBooks.php");
    exit();
}

// Get book details
$query = "SELECT id, image FROM books WHERE id = ?";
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

// Delete reservations associated with this book
$delete_reservations = "DELETE FROM reservations WHERE book_id = ?";
$stmt = $conn->prepare($delete_reservations);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$stmt->close();

// Delete the book
$query = "DELETE FROM books WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $book_id);

if ($stmt->execute()) {
    // Delete image file
    if (!empty($book['image']) && file_exists('uploads/' . $book['image'])) {
        unlink('uploads/' . $book['image']);
    }
}
$stmt->close();

header("Location: manageBooks.php?message=Book deleted successfully");
exit();
?>
