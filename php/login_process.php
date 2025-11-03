<?php
session_start();
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, role, status FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $username, $hashed_password, $role, $status);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            if ($status == 'active') {
                $_SESSION['loggedin'] = true;
                $_SESSION['id'] = $id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;

                // Redirect to the appropriate dashboard
                switch ($role) {
                    case 'admin':
                        header("location: ../admin_dashboard.php");
                        break;
                    case 'wholesaler':
                        header("location: ../wholesaler_dashboard.php");
                        break;
                    case 'retailer':
                        header("location: ../retailer_dashboard.php");
                        break;
                    case 'supplier':
                        header("location: ../supplier_dashboard.php");
                        break;
                }
            } else {
                echo "Your account is not yet active.";
            }
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No account found with that email.";
    }

    $stmt->close();
    $conn->close();
}
?>