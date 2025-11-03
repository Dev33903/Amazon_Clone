<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("location: ../login.html");
    exit;
}
include 'database.php';

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Start a transaction
    $conn->begin_transaction();

    try {
        // Delete pricing
        $stmt_price = $conn->prepare("DELETE FROM pricing WHERE product_id = ?");
        $stmt_price->bind_param("i", $product_id);
        $stmt_price->execute();
        $stmt_price->close();

        // Delete product
        $stmt_product = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt_product->bind_param("i", $product_id);
        $stmt_product->execute();
        $stmt_product->close();

        // Commit the transaction
        $conn->commit();

        header("location: ../admin_manage_products.php");
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        echo "Error deleting product: " . $exception->getMessage();
    }
}
$conn->close();
?>