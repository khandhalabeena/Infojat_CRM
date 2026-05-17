<?php
session_start();

if (isset($_POST['selected_products']) && !empty($_POST['selected_products'])) {
    $_SESSION['selected_products'] = $_POST['selected_products'];
    header("Location: quotation-create.php");
    exit();
} else {
    $_SESSION['status'] = "Please select at least one product!";
    header("Location: product.php");
    exit();
}
?>
