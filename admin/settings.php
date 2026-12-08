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
        <span class="nav-page">Settings</span>
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <a href="upload-logo.php" class="btn p-0 ml-4 mt-4 p-1">
                        <h5>Update logo</h5>
                    </a>
                </div>
                <div class="col-sm-12">
                    <a href="upload-favicon.php" class="btn p-0 ml-4 mt-4 p-1">
                        <h5>Update favicon</h5>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>