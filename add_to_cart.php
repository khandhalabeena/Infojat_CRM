<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
print_r("SELECT * FROM products WHERE id = '$id'");die;
    $sql = "SELECT * FROM products WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['cart'][] = [
            'name' => $row['product_name'],
            'image' => $row['product_image'],
            'price' => $row['price']
        ];
    }
}

header("Location: cart.php");
