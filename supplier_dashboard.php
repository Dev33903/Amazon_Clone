<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'supplier') {
    header("location: login.html");
    exit;
}
include 'php/database.php';

$supplier_id = $_SESSION['id'];
$products_result = $conn->prepare("
    SELECT p.name, p.description, p.image, c.name as category
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.supplier_id = ?
");
$products_result->bind_param("i", $supplier_id);
$products_result->execute();
$products = $products_result->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Supplier Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Eco-B2B</a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="php/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
    <div class="container mt-5">
        <h1>Welcome, <?php echo $_SESSION['username']; ?>! (Supplier)</h1>

        <h2 class="mt-5">Your Assigned Products</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $products->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2 class="mt-5">Payment Information (Placeholder)</h2>
        <p>Details about payments for your products will be displayed here.</p>

        <h2 class="mt-5">Feedback on Your Products (Placeholder)</h2>
        <p>Feedback submitted by customers for your products will be displayed here.</p>
    </div>
    <footer class="bg-light text-center text-lg-start mt-5">
        <div class="text-center p-3">© 2025 Copyright: Eco-B2B</div>
    </footer>
</body>
</html>
