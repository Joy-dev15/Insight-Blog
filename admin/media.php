<?php
include("db_connect.php");
global $connect;

require_once __DIR__ . "/includes/auth.php";
$currentAdminId = require_admin($connect);
$select = mysqli_query($connect, "SELECT * FROM news ORDER BY id DESC") or
die("could not upload media: ". mysqli_error($connect));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("includes/head_links.php"); ?>
</head>

<body style="background-color: white !important;">
    <!-- navbar  -->
    <?php include("includes/sidebar.php"); ?>

    <!-- Page content -->
    <div class="content pt-4">
        <?php include("includes/hamburger.php"); ?>
        <span class="nav-page">Media gallery</span>
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12 pt-3 media-gallery">
                    <?php while($row = mysqli_fetch_assoc($select)): ?>
                    <div class="media-item">
                        <img src="pictures/<?= htmlspecialchars($row["picture"]) ?>" alt="media">
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>