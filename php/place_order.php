<?php
session_start();
if (!isset($_SESSION['loggedin']) || empty($_SESSION['cart'])) {
    header("location: ../cart.php");
    exit;
}
include 'database.php';

$user_id = $_SESSION['id'];
$cart = $_SESSION['cart'];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Start a transaction
$conn->begin_transaction();

try {
    // Insert into orders table
    $stmt_order = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
    $stmt_order->bind_param("id", $user_id, $total);
    $stmt_order->execute();
    $order_id = $stmt_order->insert_id;
    $stmt_order->close();

    // Insert into order_items table
    $stmt_items = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cart as $product_id => $item) {
        $stmt_items->bind_param("iiid", $order_id, $product_id, $item['quantity'], $item['price']);
        $stmt_items->execute();
    }
    $stmt_items->close();

    // Commit the transaction
    $conn->commit();

    // Clear the cart
    unset($_SESSION['cart']);

    header("location: ../order_success.php");

} catch (mysqli_sql_exception $exception) {
    $conn->rollback();
    echo "Error placing order: " . $exception->getMessage();
}

$conn->close();
?>