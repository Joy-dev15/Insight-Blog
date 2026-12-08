<?php
include("admin/db_connect.php");
global $connect;
$favicon = mysqli_query($connect, "SELECT * FROM favicon LIMIT 1") or
die("could not select favicon ". mysqli_error($connect));
$faviconData = mysqli_fetch_assoc($favicon);
$styleVersion = filemtime(__DIR__ . "/../style.css");
?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="admin/pictures/<?= htmlspecialchars($faviconData['picture']) ?>" type="image/x-icon">

  <!-- Boostrap csss-->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="font/css/fontawesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- font awesome-->
  <link href="font/css/fontawesome.css" rel="stylesheet">
  <link href="font/css/brands.css" rel="stylesheet">
  <link href="font/css/solid.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=<?= (int) $styleVersion ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Italianno&display=swap" rel="stylesheet">


  <!-- jQuery library -->
  <script src="js/jquery.min.js"></script>
  <!-- Popper JS -->
  <script src="js/popper.min.js"></script>
  <!-- Latest compiled JavaScript -->
  <script src="js/bootstrap.min.js"></script>
  