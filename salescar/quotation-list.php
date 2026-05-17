<?php
session_start();
include('includes/header.php');
include('includes/sidebar.php');
include('includes/navbar.php');
include('assets/config/dbcon.php');

// Fetch all quotations
$query = "SELECT * FROM quotations ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Quotation List</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Quotations</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="container">
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                    <?php
                    if (isset($_SESSION['status'])) {
                        echo "<h4 class='alert alert-success'>" . $_SESSION['status'] . "</h4>";
                        unset($_SESSION['status']);
                    }
                    ?>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Quotations</h3>
                        </div>

                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Quotation ID</th>
                                        <th>Customer Name</th>
                                        <th>Customer Email</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $row['id']; ?></td>
                                                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['customer_email']); ?></td>
                                                <td>
                                                    <?php
                                                    if (!empty($row['created_at'])) {
                                                        echo date('d-m-Y', strtotime($row['created_at']));
                                                    } else {
                                                        echo "N/A";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="quotation-view.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">View</a>
                                                    <a href="quotation-delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this quotation?')">Delete</a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center'>No quotations found.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<?php include('includes/footer.php'); ?>


