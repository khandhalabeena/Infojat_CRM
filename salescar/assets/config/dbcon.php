<?php
   
   $servername = "127.0.0.1";
   $username = "root";
   $password = "";
   $dbname = "infojat_crm";

   $conn = mysqli_connect($servername,$username,$password,$dbname);

   if(!$conn)
   {
    header("Location : ../errors/db.php");
    die();
   }
   
   //  else
   //  {
   //   echo "<h1>Connection Successfully..</h1><br>";
   //  }
    ?>