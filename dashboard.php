<?php
// This is a shared dashboard for wholesalers and retailers.
// It should be included by wholesaler_dashboard.php and retailer_dashboard.php.
if (!isset($_SESSION['loggedin'])) {
    header("location: login.html");
    exit;
}
include 'php/database.php';

// Fetch user's order history
$user_id = $_SESSION['id'];
$orders_result = $conn->prepare("SELECT id, total_amount, status, order_date FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$orders_result->bind_param("i", $user_id);
$orders_result->execute();
$orders = $orders_result->get_result();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Eco-B2B</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="products_loggedin.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">Cart</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="feedback.php">Submit Feedback</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="php/logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>

        <h2 class="mt-5">Your Order History</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $orders->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>$<?php echo $row['total_amount']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['order_date']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2 class="mt-5">Your Submitted Feedback</h2>
        <?php
        $feedback_result = $conn->prepare("
            SELECT p.name as product_name, f.feedback_text, f.reply_text
            FROM feedback f
            JOIN products p ON f.product_id = p.id
            WHERE f.user_id = ?
            ORDER BY f.feedback_date DESC
        ");
        $feedback_result->bind_param("i", $user_id);
        $feedback_result->execute();
        $feedback = $feedback_result->get_result();
        ?>
        <?php if($feedback->num_rows > 0): ?>
            <ul class="list-group">
                <?php while($row = $feedback->fetch_assoc()): ?>
                <li class="list-group-item">
                    <strong><?php echo $row['product_name']; ?>:</strong> <?php echo $row['feedback_text']; ?>
                    <?php if(!empty($row['reply_text'])): ?>
                        <p class="mt-2"><em>Admin Reply:</em> <?php echo $row['reply_text']; ?></p>
                    <?php endif; ?>
                </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>You have not submitted any feedback.</p>
        <?php endif; ?>
    </div>
    <!-- Footer -->
    <footer class="bg-light text-center text-lg-start mt-5">
        <div class="text-center p-3">
            © 2025 Copyright: Eco-B2B
        </div>
    </footer>
</body>
</html>
