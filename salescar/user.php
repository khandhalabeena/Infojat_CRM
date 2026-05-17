<?php
session_start();
 include('includes/header.php');
 include('C:/xampp/htdocs/php/fs/assets/config/dbcon.php');
 
?>



<div class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 my-5">
                <?php
                     include('message.php');
                    ?>

                <div class="card-header bg-light">
                    <h5>Login Form</h5>
                </div>
                <div class="card-body">

                    <Form action="logincode.php" method="POST">
                        <div class="form-group">
                            <label for="">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="username" required>
                        </div>
                        <div class="form-group">
                            <label for="">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="password" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="login_btn" class="btn btn-primary btn-block">Login </button>
                        </div>

                    </Form>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include('includes/script.php'); ?>
    <?php include('includes/footer.php'); ?>