<?php 
include("admin/db_connect.php");
global $connect;

?>

<div class="container ">
    <div class="row ">
      <div class="col-sm-12 footer-dis mt-3">
        <p class="footer-f-p"> © 2026 Insight blog. All rights reserved</p>
        <?php $logo = mysqli_query($connect, "SELECT * FROM logo")
        or die("could not select logo ". mysqli_error($connect));
        $logoResult = mysqli_fetch_assoc($logo); ?>
        <a class="logo-a" href="index.php"><img class="f-logo" src="admin/pictures/<?= htmlspecialchars($logoResult['picture']) ?>" alt=""></a>
      </div>
    </div>
  </div>