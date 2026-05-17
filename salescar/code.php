<?php
session_start();
include('assets/config/dbcon.php');

// ================== User Registration ===================
if (isset($_POST['addUser'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hash = $password;

    $reg_query = "INSERT INTO login (username,password) VALUES ('$username','$hash')";
    $reg_query_run = mysqli_query($conn, $reg_query);

    $_SESSION['status'] = $reg_query_run ? "Registration successfully." : "USER not added.";
    header("Location: registereduser.php");
}

// ================== Add Category ===================
if (isset($_POST['addCategory'])) {
    $name = $_POST['cat_name'];
    $status = ($_POST['status'] == 1) ? 1 : 0;

    $cat_query = "INSERT INTO category (cat_name,status) VALUES ('$name','$status')";
    $cat_query_run = mysqli_query($conn, $cat_query);

    $_SESSION['status'] = $cat_query_run ? "Category added successfully." : "Category not added.";
    header("Location: category.php");
}

// ================== Add Product ===================
if (isset($_POST['addProduct'])) {
    $product_code = $_POST['product_code'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $mrp = $_POST['mrp'] ?? $price; // Use MRP if provided, otherwise use price
    $gst_percentage = $_POST['gst_percentage'];
    $quantity = $_POST['quantity'];
    $image = $_FILES["image"]["name"];

    $extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed_extensions = array("jpg", "jpeg", "png", "gif");

    if (!in_array($extension, $allowed_extensions)) {
        echo "<script>alert('Invalid format. Only jpg / jpeg / png / gif format allowed');</script>";
        exit();
    }

    $imgnewfile = md5($image) . time() . '.' . $extension;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], "assets/" . $imgnewfile)) {
        $query = mysqli_query($conn, "INSERT INTO product (product_code, name, description, price, mrp, gst_percentage, quantity, image) 
                                      VALUES ('$product_code', '$name', '$description', '$price', '$mrp', '$gst_percentage', '$quantity', '$imgnewfile')");

        if ($query) {
            $_SESSION['status'] = "Product added successfully.";
            header("Location: product.php");
            exit();
        } else {
            echo "<script>alert('Something went wrong. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Failed to upload image. Please try again.');</script>";
    }
}

// ================== Update Product ===================
if (isset($_POST['updateProduct'])) {
    $product_id = $_POST['id'];
    $product_code = $_POST['product_code'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $gst_percentage = $_POST['gst_percentage'];
    $quantity = $_POST['quantity'];
    $image = $_FILES["image"]["name"];
    $old_image = $_POST['old_image'];

    if ($image != '') {
        $extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "gif");

        if (!in_array($extension, $allowed_extensions)) {
            echo "<script>alert('Invalid format. Only jpg / jpeg / png / gif format allowed');</script>";
            exit();
        }

        $imgnewfile = md5($image) . time() . '.' . $extension;
        move_uploaded_file($_FILES["image"]["tmp_name"], "assets/" . $imgnewfile);
    } else {
        $imgnewfile = $old_image;
    }

    $query = "UPDATE product SET 
                product_code='$product_code',
                name='$name',
                description='$description',
                price='$price',
                mrp='$mrp',
                gst_percentage='$gst_percentage',
                quantity='$quantity',
                image='$imgnewfile' 
              WHERE id='$product_id'";

    $query_run = mysqli_query($conn, $query);

    $_SESSION['status'] = $query_run ? "Product updated successfully." : "Product not updated. Please try again.";
    header('Location: product.php');
}

// ================== Update User ===================
if (isset($_POST['updateUser'])) {
    $user_id = $_POST['user_id'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "UPDATE login SET username = '$username', password = '$password' WHERE user_id ='$user_id'";
    $query_run = mysqli_query($conn, $query);

    $_SESSION['status'] = $query_run ? "User Updated successfully." : "USER Update Failed.";
    header("Location: registereduser.php");
}

// ================== Delete User ===================
if (isset($_POST['DeleteUserbtn'])) {
    $userid = $_POST['delete_id'];

    $query = "DELETE FROM login WHERE user_id='$userid'";
    $query_run = mysqli_query($conn, $query);

    $_SESSION['status'] = $query_run ? "User Deleted successfully." : "USER Delete Failed.";
    header("Location: registereduser.php");
}

// ================== Update Category ===================
if (isset($_POST['updateCategory'])) {
    $cat_id = $_POST['cat_id'];
    $cat_name = $_POST['cat_name'];
    $status = ($_POST['status'] == 1) ? 1 : 0;

    $query = "UPDATE category SET cat_name = '$cat_name', status = '$status' WHERE cat_id ='$cat_id'";
    $query_run = mysqli_query($conn, $query);

    $_SESSION['status'] = $query_run ? "Category Updated successfully." : "Category Update Failed.";
    header("Location: category.php");
}

// ================== Delete Category ===================
if (isset($_POST['DeleteCategorybtn'])) {
    $catid = $_POST['delete_id'];

    $query = "DELETE FROM category WHERE cat_id='$catid'";
    $query_run = mysqli_query($conn, $query);

    $_SESSION['status'] = $query_run ? "Category Deleted successfully." : "Category Delete Failed.";
    header("Location: category.php");
}

// ================== Delete Product ===================
if (isset($_POST['DeleteProductbtn'])) {
    $proid = $_POST['delete_id'];

    $query = "DELETE FROM product WHERE id='$proid'";
    $query_run = mysqli_query($conn, $query);

    $_SESSION['status'] = $query_run ? "Product Deleted successfully." : "Product Delete Failed.";
    header("Location: product.php");
}
