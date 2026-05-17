<?php
session_start();
 include('includes/header.php');
 include('includes/sidebar.php');
 include('includes/navbar.php');
 include('E:/xampp/htdocs/php/fs/assets/config/dbcon.php');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Modal -->
    <div class="modal fade" id="AddUser" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add User Page</h5>
                    <!-- <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button> -->
                </div>
                <form action="code.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for=""> Name</label>
                            <input type="text" name="username" class="form-control" placeholder="Enter User Name"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="">Password</label>
                            <input type="password" name="password" class="form-control"
                                placeholder="Enter your Password" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" name="addUser" class="btn btn-primary">Save </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <!--Delete User-->

    <div class="modal fade" id="DeleteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">DELETE User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="code.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="delete_id" class="delete_user_id">
                        <p>
                            Are you sure you want to delete this data?
                        </p>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">NO</button>
                            <button type="submit" name="DeleteUserbtn" class="btn btn-sm btn-danger">Yes ,
                                Delete.!</button>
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
                        <li class="breadcrumb-item active">Registerd User</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="container">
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
                            <h3 class="card-title">Registerd User Page

                            </h3>
                            <a href="#" data-toggle="modal" data-target="#AddUser"
                                class="btn btn-primary btn-sm float-right">Add User</a>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th> User Name</th>
                                        <th> Password</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                               $query = "SELECT * FROM login";
                               $query_run = mysqli_query($conn,$query);

                               if(mysqli_num_rows($query_run)> 0)
                               {
                                 foreach($query_run as $row)
                                 {
                                    ?>
                                    <tr>
                                        <td><?php echo $row['user_id']; ?></td>
                                        <td><?php echo $row['username']; ?></td>
                                        <td><?php echo $row['password']; ?></td>
                                        <td>
                                            <a href="registered-edit.php?user_id=<?php echo $row['user_id']; ?>"
                                                class="btn btn-info btn-sm">Edit</a>
                                            <button type="button" value="<?php echo $row['user_id']; ?>"
                                                class="btn btn-sm btn-danger deletebtn" data-target="#deleteModal"
                                                data-toggle="modal">Delete</a>
                                        </td>
                                    </tr>
                                    <?php
                                  }
                                }
                                   ?>
                                </tbody>
                            </table>
    </section>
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

        var user_id = $(this).val();
        // console.log(deletebtn);
        $('.delete_user_id').val(user_id);
        $('#DeleteModal').modal('show');
    });
});
</script>
<?php include('includes/footer.php'); ?>
