<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'retailer') {
    header("location: login.html");
    exit;
}
include 'dashboard.php';
?>