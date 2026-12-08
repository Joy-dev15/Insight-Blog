<?php
    include("db_connect.php");
    global $connect;

    require_once __DIR__ . "/includes/auth.php";
    require_once __DIR__ . "/includes/image_upload.php";
    $currentAdminId = require_admin($connect);

    $transId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
    if (!$transId || $transId < 1) {
        http_response_code(400);
        exit("Invalid favicon ID.");
    }

    $faviconStatement = mysqli_prepare($connect, "SELECT * FROM favicon WHERE id = ?");
    mysqli_stmt_bind_param($faviconStatement, "i", $transId);
    mysqli_stmt_execute($faviconStatement);
    $faviconQuery = mysqli_stmt_get_result($faviconStatement);
    $faviconData = mysqli_fetch_assoc($faviconQuery);
    if (!$faviconData) {
        http_response_code(404);
        exit("Favicon not found.");
    }

    $uploadError = null;
    if(isset($_POST["update"])){
        verify_csrf_token();
        $oldImage = $faviconData["picture"];
        try {
            $rename = store_uploaded_image(
                isset($_FILES["favicon"]) ? $_FILES["favicon"] : [],
                __DIR__ . DIRECTORY_SEPARATOR . "pictures"
            );
        } catch (RuntimeException $error) {
            $uploadError = $error->getMessage();
        }

        if ($uploadError === null) {
            $updateStatement = mysqli_prepare($connect, "UPDATE favicon SET picture = ? WHERE id = ?");
            mysqli_stmt_bind_param($updateStatement, "si", $rename, $transId);
            if (mysqli_stmt_execute($updateStatement)) {
                $oldPath = __DIR__ . DIRECTORY_SEPARATOR . "pictures" . DIRECTORY_SEPARATOR . basename($oldImage);
                if (basename($oldImage) === $oldImage && is_file($oldPath)) {
                    unlink($oldPath);
                }
                header("location: upload-favicon.php");
                exit;
            }

            unlink(__DIR__ . DIRECTORY_SEPARATOR . "pictures" . DIRECTORY_SEPARATOR . $rename);
            error_log("Could not update favicon: " . mysqli_stmt_error($updateStatement));
            $uploadError = "The favicon could not be updated.";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("includes/head_links.php") ?>
</head>
<body>
    <a class=" nav-link text-dark" href="upload-favicon.php"><h6><i class="fa fa-arrow-left mr-2 mt-3"></i>Back</h6></a>
    <div class="container">
        <div class="row">
                <div class="col-sm-12 pl-5">
                    <?php if ($uploadError !== null): ?>
                        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($uploadError) ?></div>
                    <?php endif; ?>
                    <form action="" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                        <div class="form-group">
                            <label for="image">update favicon</label>
                            <input type="file" name="favicon" id="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                            <input type="submit" name="update" value="save" class="btn btn-success mt-2">
                        </div>
                    </form>
                </div>
        </div>
    </div>
</body>
</html>