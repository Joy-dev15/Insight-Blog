<?php
include("db_connect.php");
global $connect;

require_once __DIR__ . "/includes/auth.php";
$currentAdminId = require_admin($connect);

if (isset($_POST["submit"])) {
    verify_csrf_token();
    $title = isset($_POST["name"]) && is_string($_POST["name"]) ? trim($_POST["name"]) : "";
    $insertStatement = mysqli_prepare($connect, "INSERT INTO category (name) VALUES (?)");
    mysqli_stmt_bind_param($insertStatement, "s", $title);
    $insert = mysqli_stmt_execute($insertStatement);
}

if (isset($_POST["delete_category_id"])) {
    verify_csrf_token();
    $transId = filter_var($_POST["delete_category_id"], FILTER_VALIDATE_INT);
    if ($transId === false || $transId < 1) {
        http_response_code(400);
        exit("Invalid category ID.");
    }
    $deleteCategory = mysqli_prepare($connect, "DELETE FROM category WHERE id = ?");
    mysqli_stmt_bind_param($deleteCategory, "i", $transId);
    $remove = mysqli_stmt_execute($deleteCategory);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    include("includes/head_links.php");
    ?>
</head>

<body style="background-color: white !important;">
    <!-- navbar  -->
    <?php
    include("includes/sidebar.php");
    ?>
    <!-- Page content -->
    <div class="content pt-4">
        <?php include("includes/hamburger.php"); ?>
        <span class="nav-page">Categories</span>
        <div class="container-fluid justify-content-center mt-5">

            <div class="row">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h5 class="text-success "><?php if (isset($insert)) echo 'Successful'; ?></h5>
                            <form action="" method="post">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                                <div class="form-group">
                                    <label for="name">Title</label>
                                    <input type="text" id="name" name="name" class="form-control">
                                </div>
                                <input type="submit" name="submit" id="submit" class="btn btn-danger">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php

            $select = mysqli_query($connect, "SELECT * FROM category order by id desc") or
                die("could not select " . mysqli_error($connect));

            // $count = 0;
                // $name[] = "";
                // if (mysqli_num_rows($select) > $count) {
                //     while ($row = mysqli_fetch_assoc($select)) {
                //         $id[] = $row['id'];
                //         $name[] = $row['name'];

                //         $count++;
                //     }
                // }
            $sn = 1;
            ?>
            <div class="row">
                <div class="container-fluid mt-5">
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Sn</th>
                                        <th>Name</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($select)): ?>
                                    <tr>
                                        <td><span class="btn snbtn"><?= $sn++ ?></span></td>
                                        <td><strong><?= ucfirst(htmlspecialchars($row["name"])) ?></strong></td>
                                        <td><a href="update-cat.php?id=<?= (int) $row['id'] ?>" class="text-success"> <i class="fa fa-edit"></i> </a></td>
                                        <td>
                                            <form method="post" action="category.php" onsubmit="return confirm('Delete this category?');">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                                                <input type="hidden" name="delete_category_id" value="<?= (int) $row['id'] ?>">
                                                <button type="submit" class="btn btn-link text-danger p-0" aria-label="Delete category"><i class="fa fa-trash-alt"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>