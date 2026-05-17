<?php
session_start();
 include('includes/header.php');
 include('includes/sidebar.php');
 include('includes/navbar.php');
include('assets/config/dbcon.php');

 
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Modal -->
    <div class="modal fade" id="AddCategory" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Category Page</h5>
                    <!-- <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button> -->
                </div>
                <form action="code.php" method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="">Category Name</label>
                            <input type="text" name="cat_name" class="form-control" placeholder="Add Category Name"
                                required>

                        </div>
                        <div class="form-group">
                            <label for="">Status</label>
                            <input type="checkbox" name="status" class="form-control" value="1"  >
                            
                            
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="addCategory" class="btn btn-primary">Save </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--DELETE MODAL-->

    <div class="modal fade" id="DeleteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Delete Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="code.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="delete_id" class="delete_cat_id">
                        <p>
                            Are you sure.you want to delete this data?
                        </p>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                            <button type="submit" name="DeleteCategorybtn" class="btn btn-primary">Yes,Delete. </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Admin Panel</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Category</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <?php
                if(isset($_SESSION['status']))
                {
                    echo "<h4>".$_SESSION['status']."</h4>";
                    unset($_SESSION['status']);
                }

                ?>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Category Page

                        </h3>
                        <a href="#" data-toggle="modal" data-target="#AddCategory"
                            class="btn btn-primary btn-sm float-right">Add Category</a>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th> Name</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <?php         
                                $query = "SELECT * FROM category";
                                $query_run = mysqli_query($conn,$query);

                                if(mysqli_num_rows($query_run)> 0)
                                {
                                  foreach($query_run as $row)
                                  {
                                    ?>
                                <tr>
                                    <td><?php echo $row['cat_id']; ?></td>
                                    <td><?php echo $row['cat_name']; ?></td>
                                    <td><?php echo $row['status']; ?></td>
                                    <td>
                                        <a href="category-edit.php?cat_id=<?php echo $row['cat_id']; ?>"
                                            class="btn btn-info btn-sm">Edit</a>
                                        <button type="button" value="<?php echo $row['cat_id']; ?>"
                                            class="btn btn-danger btn-sm deletebtn" data-target="#deleteModal"
                                            data-toggle="modal">Delete</button>
                                    </td>
                                </tr>

                                <?php
                                  }
                                }
                                else
                                {
                                   ?>
                                
                                    NO record Found.
                            
                                <?php 
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include('includes/script.php'); ?>
<script>
$(document).ready(function() {
    $('.deletebtn').click(function(e) {
        e.preventDefault();

        var cat_id = $(this).val();
        $('.delete_cat_id').val(cat_id);
        $('#DeleteModal').modal('show');

    });
});
</script>
<?php include('includes/footer.php'); ?>