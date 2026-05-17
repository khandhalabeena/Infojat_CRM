<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit();
}

// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "infojat_crm";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Get form values
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];

// Handle image upload
$targetDir = "uploads/";
$imageName = basename($_FILES["image"]["name"]);
$targetFile = $targetDir . time() . "_" . $imageName;

if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
  // Save to DB
  $imagePath = $targetFile;
  $sql = "INSERT INTO products (name, description, price, image) 
          VALUES ('$name', '$description', '$price', '$imagePath')";

  if (mysqli_query($conn, $sql)) {
    header("Location: product.php?success=1");
    exit();
  } else {
    echo "Error: " . mysqli_error($conn);
  }
} else {
  echo "Sorry, image upload failed.";
}

mysqli_close($conn);
?>
