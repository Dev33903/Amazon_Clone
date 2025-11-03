<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback Submitted</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Feedback Submitted Successfully!</h1>
        <p>Thank you for your feedback.</p>
        <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
    </div>
</body>
</html>