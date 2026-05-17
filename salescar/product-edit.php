<?php
session_start();
include('includes/header.php');
include('includes/sidebar.php');
include('includes/navbar.php');
include('assets/config/dbcon.php');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Product</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Edit Product</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="container">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Edit Product Page</h3>
                            <a href="product.php" class="btn btn-danger btn-sm float-right">Back</a>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <form action="code.php" method="POST" enctype="multipart/form-data">
                                        <?php
                                        if (isset($_GET['id'])) {
                                            $id = $_GET['id'];
                                            $query = "SELECT * FROM product WHERE id='$id' LIMIT 1";
                                            $query_run = mysqli_query($conn, $query);

                                            if (mysqli_num_rows($query_run) > 0) {
                                                foreach ($query_run as $row) {
                                        ?>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                            <div class="form-group">
                                                <label for="">Product Code</label>
                                                <input type="text" name="product_code" value="<?= htmlspecialchars($row['product_code']) ?>" class="form-control" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="">Product Name</label>
                                                <input type="text" name="name" value="<?= $row['name'] ?>" class="form-control" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="">Description</label>
                                                <textarea name="description" class="form-control" required><?= htmlspecialchars($row['description']) ?></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="">Quantity</label>
                                                <input type="number" name="quantity" value="<?= $row['quantity'] ?>" class="form-control" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="">Price</label>
                                                <input type="number" name="price" value="<?= $row['price'] ?>" class="form-control" placeholder="Price" min="1" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="">MRP (Maximum Retail Price)</label>
                                                <input type="number" name="mrp" value="<?= $row['mrp'] ?? $row['price'] ?>" class="form-control" placeholder="MRP" min="1">
                                            </div>
                                            <div class="form-group">
                                                <label for="">GST Percentage</label>
                                                <input type="number" name="gst_percentage" value="<?= $row['gst_percentage'] ?>" class="form-control" placeholder="GST Percentage" min="0" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="">Product Image</label>
                                                <input type="file" name="image" class="form-control">
                                                <input type="hidden" name="old_image" value="<?= $row['image'] ?>">
                                                <span style="color:red; font-size:12px;">Only jpg / jpeg / png / gif format allowed.</span>
                                            </div>

                                            <div class="form-group">
                                                <img src="assets/<?= $row['image'] ?>" alt="Image" width="90px">
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" name="updateProduct" class="btn btn-info">Update</button>
                                        </div>
                                        <?php
                                                }
                                            }
                                        }
                                        ?>
                                    </form>
                                </div>
                            </div>
                        </div><!-- /.card-body -->
                    </div><!-- /.card -->
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('includes/script.php'); ?>
<?php include('includes/footer.php'); ?>
