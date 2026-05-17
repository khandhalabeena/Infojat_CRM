<?php
 
 session_start();
  include('includes/header.php');
  include('includes/sidebar.php');
  include('includes/navbar.php');
  include('C:/xampp/htdocs/php/fs/assets/config/dbcon.php');
 
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"></h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Edit-Registerd User</li>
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
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Edit-Registerd User Page</h3>
                            <a href="registereduser.php" class="btn btn-danger btn-sm float-right">Back</a>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <form action="code.php" method="POST" enctype="multipart/form-data">
                                        <?php
                            if(isset($_GET['user_id']))
                            {
                             $user_id = $_GET['user_id'];
                             $query = "SELECT * FROM login WHERE user_id = '$user_id' LIMIT 1";
                             $query_run = mysqli_query($conn,$query);

                             if(mysqli_num_rows($query_run) > 0)
                             {
                              foreach($query_run as $row)
                              {
                                ?>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <input type="hidden" name="user_id"
                                                    value="<?php  echo $row['user_id']?>">
                                            </div>
                                            <div>
                                                <label for=""> Name</label>
                                                <input type="text" name="username" value="<?php echo $row['username']?>"
                                                    class="form-control" placeholder="Enter User Name">
                                            </div>
                                            <div class="form-group">
                                                <label for="">Password</label>
                                                <input type="password" name="password"
                                                    value="<?php echo $row['password']?>" class="form-control"
                                                    placeholder="Enter your Password">
                                            </div>
                                            <?php
                                               }  
                                               }
                                               else
                                                {
                                                 echo "<h4>No Record Found.</h4>";
                                                }
                                              }
                                             ?>
                                            <div class="modal-footer">
                                                <button type="submit" name="updateUser" class="btn btn-info">Update
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
</div>
<?php include('includes/script.php'); ?>
    <?php include('includes/footer.php'); ?>

