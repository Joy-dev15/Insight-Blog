<?php
include ("db_connect.php");
global $connect;

require_once __DIR__ . "/includes/auth.php";
$currentAdminId = require_admin($connect);

$transId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$transId || $transId < 1) {
    http_response_code(400);
    exit("Invalid category ID.");
}

$selectStatement = mysqli_prepare($connect, "SELECT id, name FROM category WHERE id = ?");
mysqli_stmt_bind_param($selectStatement, "i", $transId);
mysqli_stmt_execute($selectStatement);
$select = mysqli_stmt_get_result($selectStatement);

if(mysqli_num_rows($select)){
    while($row = mysqli_fetch_assoc($select)){
        $id = $row["id"];
        $transName = $row["name"];
    }
}

if(isset($_POST["submit"])){
    verify_csrf_token();
    $name = isset($_POST["name"]) && is_string($_POST["name"]) ? trim($_POST["name"]) : "";
    $updateStatement = mysqli_prepare($connect, "UPDATE category SET name = ? WHERE id = ?");
    mysqli_stmt_bind_param($updateStatement, "si", $name, $transId);
    $insert = mysqli_stmt_execute($updateStatement);

    if($insert){
        header("location: category.php");
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("includes/head_links.php");?>
</head>
<body>
    <a class=" nav-link text-dark" href="category.php"><h6><i class="fa fa-arrow-left mr-2"></i>Back</h6></a>
     <div class="container mt-5">
        <div class="row pt-5">
            <div class="col-lg-12">
                <h5 class="text-success"><?php if(isset($insert)) echo "successful" ?></h5>
                <form action="" method="post">
                    <div class="form-group">
                        <label for="">Title</label>
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($transName) ?>" class="form-control">
                    </div>
                    <input type="submit" name="submit" id="submit" class="btn btn-danger">
                </form>
            </div>
        </div>
     </div>

    
</body>
</html>