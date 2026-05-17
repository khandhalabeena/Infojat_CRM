<?php
ob_start(); // Start output buffering
session_start();
include('assets/config/dbcon.php');

if (isset($_POST['createQuotation'])) {
    if (isset($_POST['selected_products']) && !empty($_POST['selected_products'])) {
        $_SESSION['selected_products'] = $_POST['selected_products'];
        header("Location: quotation-create.php");
        exit();
    } else {
        $_SESSION['status'] = "Please select at least one product!";
        header("Location: product.php");
        exit();
    }
}


include('includes/header.php');
include('includes/sidebar.php');
include('includes/navbar.php');

// Ensure product table has necessary columns
$columns = [
    'product_code VARCHAR(100) NULL',
    'description TEXT NULL',
    'quantity INT DEFAULT 1'
];
foreach ($columns as $column) {
    @mysqli_query($conn, "ALTER TABLE product ADD COLUMN $column");
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Product Page</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Product</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="container">
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                    <?php
                    if (isset($_SESSION['status'])) {
                        echo "<h4>" . $_SESSION['status'] . "</h4>";
                        unset($_SESSION['status']);
                    }
                    ?>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Product Page</h3>
                            <a href="#" data-toggle="modal" data-target="#AddProduct" class="btn btn-primary btn-sm float-right">Add Product</a>
                        </div>
                        <div class="card-body">

                            <!-- ✅ Form to create quotation from selected products -->
                            <form method="POST" action="product.php">

                                <table id="example1" class="table table-bordered table-striped nowrap" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Select</th>
                                            <th>ID</th>
                                            <th>Product Code</th>
                                            <th>Product Name</th>
                                            <th>Description</th>
                                            <th>Quantity</th>
                                            <th>Image</th>
                                            <th>Price (₹)</th>
                                            <th>MRP (₹)</th>
                                            <th>GST (%)</th>
                                            <th>GST Amount (₹)</th>
                                            <th>Total Price (₹)</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $ret = mysqli_query($conn, "SELECT * FROM product");
                                        if (mysqli_num_rows($ret) > 0) {
                                            while ($row = mysqli_fetch_assoc($ret)) {
                                                $gst = ($row['price'] * $row['gst_percentage']) / 100;
                                                $total_price = $row['price'] + $gst;
                                                echo "<tr>
                                                    <td><input type='checkbox' name='selected_products[]' value='{$row['id']}'></td>
                                                    <td>{$row['id']}</td>
                                                    <td>{$row['product_code']}</td>
                                                    <td>{$row['name']}</td>
                                                    <td>{$row['description']}</td>
                                                    <td>{$row['quantity']}</td>
                                                    <td><img src='assets/{$row['image']}' width='80' height='80'></td>
                                                    <td>₹" . number_format($row['price'], 2) . "</td>
                                                    <td>₹" . number_format($row['mrp'], 2) . "</td>
                                                    <td>{$row['gst_percentage']}%</td>
                                                    <td>₹" . number_format($gst, 2) . "</td>
                                                    <td>₹" . number_format($total_price, 2) . "</td>
                                                    <td>
                                                        <a href='product-edit.php?id={$row['id']}' class='btn btn-info btn-sm'>Edit</a>
                                                        <button type='button' value='{$row['id']}' class='btn btn-danger btn-sm deletebtn' data-toggle='modal' data-target='#DeleteModal'>Delete</button>
                                                    </td>
                                                </tr>";
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>

                                <!-- Button to create quotation -->
                                <button type="submit" class="btn btn-success mt-2" name="createQuotation">Create Quotation</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="DeleteModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="code.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Product</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="delete_id" class="delete_id">
                    <p>Are you sure you want to delete this product?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                    <button type="submit" name="DeleteProductbtn" class="btn btn-danger">Yes, Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for adding product -->
<div class="modal fade" id="AddProduct" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="code.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Product</h5>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Product Code</label>
                        <input type="text" name="product_code" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="">Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="">Price</label>
                        <input type="number" name="price" class="form-control" min=1 required>
                    </div>
                    <div class="form-group">
                        <label for="">MRP (Maximum Retail Price)</label>
                        <input type="number" name="mrp" class="form-control" min=1 placeholder="Leave empty to use price as MRP">
                    </div>
                    <div class="form-group">
                        <label for="">GST Percentage</label>
                        <input type="number" name="gst_percentage" class="form-control" min=0 required>
                    </div>
                    <div class="form-group">
                        <label for="">Quantity</label>
                        <input type="number" name="quantity" class="form-control" min=1 required>
                    </div>
                    <div class="form-group">
                        <label for="">Product Image</label>
                        <input type="file" class="form-control" name="image" required>
                        <span style="color:red; font-size:12px;">Only jpg / jpeg / png / gif format allowed.</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="addProduct" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('includes/script.php'); ?>
<script>
    $(document).ready(function() {
        $('.deletebtn').click(function(e) {
            e.preventDefault();
            var id = $(this).val();
            $('.delete_id').val(id);
            $('#DeleteModal').modal('show');
        });
    });
</script>
<?php include('includes/footer.php'); ?>
<?php ob_end_flush(); ?>
