<?php
include("db_connect.php");
global $connect;

require_once __DIR__ . "/includes/auth.php";
$currentAdminId = require_admin($connect);

$select = "SELECT visit_date, page_visited, page_views
           FROM visitors
           ORDER BY visit_date DESC, page_views DESC";
$sql = mysqli_query($connect, $select) or die("could not select visitor " . mysqli_error($connect));

$sn = 1;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    include("includes/head_links.php");
    ?>
</head>

<body>
    <!-- navbar  -->
    <?php
    include("includes/sidebar.php");
    ?>

    <!-- Page content -->
    <div class="content pt-4">
        <?php include("includes/hamburger.php"); ?>
        <span class="nav-page">Traffic</span>
        <div class="container-fluid mt-3">
            <div class="row justify-content-center">
                <div class="col-sm-12">
                    <table class="table table-border table-hover">
                        <thead class="th-bg">
                            <tr>
                                <th class="scoop-sm-dis">Sn</th>
                                <th>Date</th>
                                <th>Page</th>
                                <th>Page views</th>
                            </tr>
                        </thead>
                        <tbody class="table-bg">
                            <?php while ($row = mysqli_fetch_assoc($sql)): ?>
                                <tr class="table-bg">
                                    <td class="scoop-sm-dis"><?= $sn++ ?></td>
                                    <td><?= htmlspecialchars($row["visit_date"]) ?></td>
                                    <td><?= htmlspecialchars($row["page_visited"]) ?></td>
                                    <td><?= (int) $row["page_views"] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</body>

</html>