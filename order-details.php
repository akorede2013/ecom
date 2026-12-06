<?php

session_start();

// Check whether the customer is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
// Load the database connection
require_once "config/database.php";
// Retrieve the order ID from the URL
$order_id = $_GET['id'] ?? null;
// Retrieve the selected order belonging to the logged-in customer
$sql = "SELECT * FROM orders
        WHERE id = :id
        AND user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    'id' => $order_id,
    'user_id' => $_SESSION['user_id']
]);

$order = $stmt->fetch(PDO::FETCH_ASSOC);

// Check whether the order exists
if (!$order) {
    die("Order not found.");
}
// Validate the order ID
if (!filter_var($order_id, FILTER_VALIDATE_INT) || $order_id < 1) {
    die("Invalid order selected.");
}
?>