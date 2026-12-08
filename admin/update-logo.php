<?php
    include("db_connect.php");
    global $connect;

    require_once __DIR__ . "/includes/auth.php";
    require_once __DIR__ . "/includes/image_upload.php";
    $currentAdminId = require_admin($connect);

    $transId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
    if (!$transId || $transId < 1) {
        http_response_code(400);
        exit("Invalid logo ID.");
    }

    $logoStatement = mysqli_prepare($connect, "SELECT * FROM logo WHERE id = ?");
    mysqli_stmt_bind_param($logoStatement, "i", $transId);
    mysqli_stmt_execute($logoStatement);
    $logoQuery = mysqli_stmt_get_result($logoStatement);
    $logoData = mysqli_fetch_assoc($logoQuery);
    if (!$logoData) {
        http_response_code(404);
        exit("Logo not found.");
    }

    $uploadError = null;
    if(isset($_POST["update"])){
        verify_csrf_token();
        $oldImage = $logoData["picture"];
        try {
            $rename = store_uploaded_image(
                isset($_FILES["logo"]) ? $_FILES["logo"] : [],
                __DIR__ . DIRECTORY_SEPARATOR . "pictures"
            );
        } catch (RuntimeException $error) {
            $uploadError = $error->getMessage();
        }

        if ($uploadError === null) {
            $updateStatement = mysqli_prepare($connect, "UPDATE logo SET picture = ? WHERE id = ?");
            mysqli_stmt_bind_param($updateStatement, "si", $rename, $transId);
            if (mysqli_stmt_execute($updateStatement)) {
                $oldPath = __DIR__ . DIRECTORY_SEPARATOR . "pictures" . DIRECTORY_SEPARATOR . basename($oldImage);
                if (basename($oldImage) === $oldImage && is_file($oldPath)) {
                    unlink($oldPath);
                }
                header("location: upload-logo.php");
                exit;
            }

            unlink(__DIR__ . DIRECTORY_SEPARATOR . "pictures" . DIRECTORY_SEPARATOR . $rename);
            error_log("Could not update logo: " . mysqli_stmt_error($updateStatement));
            $uploadError = "The logo could not be updated.";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("includes/head_links.php") ?>
</head>
<body>
    <a class=" nav-link text-dark" href="upload-logo.php"><h6><i class="fa fa-arrow-left mr-2 mt-3"></i>Back</h6></a>
    <div class="container">
        <div class="row">
                <div class="col-sm-12 pl-5">
                    <?php if ($uploadError !== null): ?>
                        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($uploadError) ?></div>
                    <?php endif; ?>
                    <form action="" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                        <div class="form-group">
                            <label for="image">update logo</label>
                            <input type="file" name="logo" id="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                            <input type="submit" name="update" value="save" class="btn btn-success mt-2">
                        </div>
                    </form>
                </div>
        </div>
    </div>
</body>
</html>