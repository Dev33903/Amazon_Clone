<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("location: ../login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        // Fetch product details to store in cart
        include 'database.php';
        $stmt = $conn->prepare("SELECT name, image FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();

        $_SESSION['cart'][$product_id] = array(
            'name' => $product['name'],
            'image' => $product['image'],
            'price' => $price,
            'quantity' => $quantity
        );
        $stmt->close();
        $conn->close();
    }

    header("location: ../cart.php");
}
?>