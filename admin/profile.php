<?php
    include("db_connect.php");
    global $connect;

    require_once __DIR__ . "/includes/auth.php";
    $currentAdminId = require_admin($connect);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("includes/head_links.php"); ?>
</head>

<body>
    <!-- navbar  -->
    <?php include("includes/sidebar.php"); ?>

    <!-- Page content -->
    <div class="content pt-4">
        <?php include("includes/hamburger.php"); ?>
        <span class="nav-page">Profile</span>
        <div class="container-fluid profile-display">
            <div class="row container-fluid">

                <div class="col-sm-12 mt-4 pl-0" id="profileDetails">
                    <a href="edit_profile.php"><button class="proBotton p-0  btn" type="submit">
                        <h5>Edit profile details</h5>
                    </button></a>

                </div>
            </div>
        </div>
    </div>
    <!-- <script src="javascript/script.js"></script> -->
</body>
</html>