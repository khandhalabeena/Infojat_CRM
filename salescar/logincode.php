<?php
 session_start();
 include('C:/xampp/htdocs/php/fs/assets/config/dbcon.php');

 if(isset($_POST['login_btn']))
 {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $log_query = "SELECT * FROM login WHERE username='$username' AND password='$password' ";
  $log_query_run = mysqli_query($conn,$log_query);

  if(mysqli_num_rows($log_query_run) > 0)
  {
   foreach($log_query_run as $row)
   {
    $user_id = $row['id'];
    $user_name = $row['username'];
    $user_password = $row['password'];
   }
     $_SESSION['auth'] = true;
     $_SESSION['auth_user'] = [
      'user_id'=>$user_id,
      'user_name'=>$user_name,
      'user_password'=>$user_password
     ];
     $_SESSION['status'] = "Logged In Successfully.";
     header("Location: dashboard.php");
  }
  else
  {
    $_SESSION['status'] = "Invalid username and Password.";
    header("Location: user.php"); 
  }
 }
 else
 {
    $_SESSION['status'] = "Access Denied";
    header("Location: user.php");
 }
 ?>