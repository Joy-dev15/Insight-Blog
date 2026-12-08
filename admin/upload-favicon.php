<?php
    include("db_connect.php");
    global $connect;

    require_once __DIR__ . "/includes/auth.php";
    require_once __DIR__ . "/includes/image_upload.php";
    $currentAdminId = require_admin($connect);
    $uploadError = null;

    if (isset($_POST["submit"])) {
        verify_csrf_token();
        try {
            $rename = store_uploaded_image(
                isset($_FILES["favicon"]) ? $_FILES["favicon"] : [],
                __DIR__ . DIRECTORY_SEPARATOR . "pictures"
            );
        } catch (RuntimeException $error) {
            $uploadError = $error->getMessage();
        }

        if ($uploadError === null) {
            $insertStatement = mysqli_prepare($connect, "INSERT INTO favicon (picture) VALUES (?)");
            mysqli_stmt_bind_param($insertStatement, "s", $rename);
            if (!mysqli_stmt_execute($insertStatement)) {
                unlink(__DIR__ . DIRECTORY_SEPARATOR . "pictures" . DIRECTORY_SEPARATOR . $rename);
                error_log("Could not save uploaded favicon: " . mysqli_stmt_error($insertStatement));
                $uploadError = "The favicon could not be saved.";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("includes/head_links.php"); ?>
</head>

<body>
    <?php include("includes/sidebar.php") ?>
    <div class="content pt-2">
        <?php include("includes/hamburger.php"); ?>
        <span class="upload-logo pl-3">Add favicon</span>
        <div class="container mt-3">
            <div class="row">
                    <?php $favicon = mysqli_query($connect, "SELECT * FROM favicon LIMIT 1");
                        $faviconData = mysqli_fetch_assoc($favicon);
                        if(!$faviconData):?>
                <div class="col-sm-12">
                    <form action="" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                        <div class="form-group">
                            <label for="image">Upload image</label>
                            <input type="file" name="favicon" id="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                            <input type="submit" name="submit" value="upload" class="btn btn-success mt-2">
                        </div>
                    </form>
                </div>
                    <?php else: ?>
                <div class="col-sm-12" id="update-logo">
                    <img src="pictures/<?php echo htmlspecialchars($faviconData['picture']); ?>" alt="logo" class="favicon-img">
                    <a href="update-favicon.php?id=<?php echo $faviconData["id"] ?>" class="btn btn-primary chage-btn">
                        <h6>Change</h6>
                    </a>
                </div>
                <?php endif; ?>
                <?php if ($uploadError !== null): ?>
                    <div class="col-sm-12 alert alert-danger" role="alert"><?= htmlspecialchars($uploadError) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>