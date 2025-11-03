<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("location: login.html");
    exit;
}
include 'php/database.php';

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "
    SELECT p.id, p.name, p.description, p.image, pr.price
    FROM products p
    JOIN pricing pr ON p.id = pr.product_id
    WHERE pr.role = ?
";
if (!empty($search)) {
    $sql .= " AND p.name LIKE ?";
}
$stmt = $conn->prepare($sql);
$role = $_SESSION['role'];
if (!empty($search)) {
    $search_param = "%" . $search . "%";
    $stmt->bind_param("ss", $role, $search_param);
} else {
    $stmt->bind_param("s", $role);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Eco-B2B</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">Cart</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="php/logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        <h1>Our Products</h1>
        <form class="d-flex mb-4" method="get" action="products_loggedin.php">
            <input class="form-control me-2" type="search" placeholder="Search for products" name="search" value="<?php echo htmlspecialchars($search); ?>">
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
        <div class="row">
            <?php while($row = $result->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['name']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['name']; ?></h5>
                        <p class="card-text"><?php echo $row['description']; ?></p>
                        <p class="card-text"><strong>Price: $<?php echo $row['price']; ?></strong></p>
                        <form action="php/cart_add.php" method="post">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                            <div class="input-group">
                                <input type="number" name="quantity" class="form-control" value="1" min="1">
                                <button type="submit" class="btn btn-primary">Add to Cart</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <footer class="bg-light text-center text-lg-start mt-5">
        <div class="text-center p-3">
            © 2025 Copyright: Eco-B2B
        </div>
    </footer>
</body>
</html>
<?php
$conn->close();
?>