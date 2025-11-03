<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("location: ../login.html");
    exit;
}
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    $supplier_id = $_POST['supplier_id'];
    $price_wholesaler = $_POST['price_wholesaler'];
    $price_retailer = $_POST['price_retailer'];

    // Handle file upload
    $target_dir = "../images/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $image_path = "";
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image_path = "images/" . basename($_FILES["image"]["name"]);
    }

    // Insert product
    $stmt = $conn->prepare("INSERT INTO products (name, description, image, category_id, supplier_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssii", $name, $description, $image_path, $category_id, $supplier_id);

    if ($stmt->execute()) {
        $product_id = $stmt->insert_id;

        // Insert pricing for wholesaler
        $stmt_price_ws = $conn->prepare("INSERT INTO pricing (product_id, role, price) VALUES (?, 'wholesaler', ?)");
        $stmt_price_ws->bind_param("id", $product_id, $price_wholesaler);
        $stmt_price_ws->execute();
        $stmt_price_ws->close();

        // Insert pricing for retailer
        $stmt_price_rt = $conn->prepare("INSERT INTO pricing (product_id, role, price) VALUES (?, 'retailer', ?)");
        $stmt_price_rt->bind_param("id", $product_id, $price_retailer);
        $stmt_price_rt->execute();
        $stmt_price_rt->close();

        header("location: ../admin_manage_products.php");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>