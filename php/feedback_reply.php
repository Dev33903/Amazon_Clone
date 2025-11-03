<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("location: ../login.html");
    exit;
}
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $feedback_id = $_POST['feedback_id'];
    $reply_text = $_POST['reply_text'];

    $stmt = $conn->prepare("UPDATE feedback SET reply_text = ? WHERE id = ?");
    $stmt->bind_param("si", $reply_text, $feedback_id);

    if ($stmt->execute()) {
        header("location: ../admin_manage_feedback.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>