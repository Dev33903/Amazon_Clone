<?php
session_start();
if (!isset($_SESSION['loggedin']) || !in_array($_SESSION['role'], ['wholesaler', 'retailer'])) {
    header("location: ../login.html");
    exit;
}
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['id'];
    $product_id = $_POST['product_id'];
    $feedback_text = $_POST['feedback_text'];

    $stmt = $conn->prepare("INSERT INTO feedback (user_id, product_id, feedback_text) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $product_id, $feedback_text);

    if ($stmt->execute()) {
        header("location: ../feedback_success.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>