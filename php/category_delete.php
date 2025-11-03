<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("location: ../login.html");
    exit;
}
include 'database.php';

if (isset($_GET['id'])) {
    $category_id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $category_id);
    if ($stmt->execute()) {
        header("location: ../admin_manage_categories.php");
    } else {
        echo "Error deleting category: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>