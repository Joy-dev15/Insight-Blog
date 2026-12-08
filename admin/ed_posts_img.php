<?php

include("db_connect.php");
global $connect;
require_once "includes/image_upload.php";
require_once __DIR__ . "/includes/auth.php";
$currentAdminId = require_admin($connect);

$transId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$transId = $transId && $transId > 0 ? $transId : 0;
if ($transId < 1) {
    http_response_code(400);
    exit("Invalid post ID.");
}

$selectStatement = mysqli_prepare($connect, "SELECT picture FROM news WHERE id = ?");
mysqli_stmt_bind_param($selectStatement, "i", $transId);
mysqli_stmt_execute($selectStatement);
$logoQuery = mysqli_stmt_get_result($selectStatement);

if (mysqli_num_rows($logoQuery) > 0) {
    $row = mysqli_fetch_assoc($logoQuery);
    $image = $row["picture"];
} else {
    die("Post not found.");
}

$uploadError = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (empty($_POST) && empty($_FILES) && !empty($_SERVER["CONTENT_LENGTH"])) {
        $uploadError = "The upload request exceeds the server's " . ini_get("post_max_size") . " request limit.";
    } elseif (isset($_POST["update"])) {
        verify_csrf_token();
        try {
            $newImage = store_uploaded_image(
                isset($_FILES["picture"]) ? $_FILES["picture"] : [],
                __DIR__ . DIRECTORY_SEPARATOR . "pictures"
            );
        } catch (RuntimeException $error) {
            $uploadError = $error->getMessage();
        }

        if ($uploadError === null) {
            $updateStatement = mysqli_prepare(
                $connect,
                "UPDATE news SET picture = ? WHERE id = ?"
            ) or die("Could not prepare picture update: " . mysqli_error($connect));
            mysqli_stmt_bind_param($updateStatement, "si", $newImage, $transId) or
                die("Could not bind picture update: " . mysqli_stmt_error($updateStatement));
            if (!mysqli_stmt_execute($updateStatement)) {
                unlink(__DIR__ . DIRECTORY_SEPARATOR . "pictures" . DIRECTORY_SEPARATOR . $newImage);
                die("Could not update post picture: " . mysqli_stmt_error($updateStatement));
            }

            $oldPath = __DIR__ . DIRECTORY_SEPARATOR . "pictures" . DIRECTORY_SEPARATOR . basename($image);
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
            header("location: posts.php");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("includes/head_links.php") ?>
</head>

<body>
    <a class=" nav-link text-dark" href="posts.php">
        <h6><i class="fa fa-arrow-left mr-2 mt-3"></i>Back</h6>
    </a>
    <div class="container mt-2">
        <div class="row">
            <div class="col-sm-12">
                <?php if ($uploadError !== null): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($uploadError) ?></div>
                <?php endif; ?>
                <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                <div class="mb-4">
                    <p class="current-pic">current picture</p>
                    <img width="150px" height="150px" src="pictures/<?= htmlspecialchars($image) ?>" alt="">
                </div>
                    <div class="form-group">
                    <label for="">Choose a different picture</label>
                    <input type="file" id="name" name="picture" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                    <input type="submit" name="update" value="save" class="btn btn-success mt-2">
                </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>