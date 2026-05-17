<?php
if(isset($_SESSION['status']))
{
    ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
 Invalid username and password
  <!-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> -->
    <!-- <span aria-hidden="true">&times;</span> -->
  <!-- </button> -->
</div>
<?php
unset($_SESSION['status']);
}
?>