<?php
session_start();
include 'navbar.php';
include 'sidebar.php';
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <h1>Your Cart</h1>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">

      <?php
      if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
          echo '<table class="table table-bordered">';
          echo '<thead><tr><th>Product</th><th>Image</th><th>Price</th><th>Action</th></tr></thead><tbody>';
          foreach ($_SESSION['cart'] as $index => $item) {
              echo '<tr>';
              echo '<td>' . $item['name'] . '</td>';
              echo '<td><img src="uploads/' . $item['image'] . '" width="80"></td>';
              echo '<td>₹' . $item['price'] . '</td>';
              echo '<td><a href="remove_from_cart.php?index=' . $index . '" class="btn btn-danger btn-sm">Remove</a></td>';
              echo '</tr>';
          }
          echo '</tbody></table>';
      } else {
          echo '<div class="alert alert-info">Your cart is empty.</div>';
      }
      ?>

    </div>
  </section>
</div>

<?php include 'footer.php'; ?>
