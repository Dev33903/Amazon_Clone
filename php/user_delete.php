<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("location: ../login.html");
    exit;
}
include 'database.php';

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        header("location: ../admin_manage_users.php");
    } else {
        echo "Error deleting user: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>