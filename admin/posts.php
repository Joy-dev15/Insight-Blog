<?php
include("db_connect.php");
global $connect;

require_once "includes/sanitize.php";
require_once "includes/image_upload.php";

$remove = false;
$insert = false;
$rename = null;

require_once __DIR__ . "/includes/auth.php";
$currentAdminId = require_admin($connect);

if (isset($_POST["delete_post_id"])) {
    verify_csrf_token();
    $transId = filter_var($_POST["delete_post_id"], FILTER_VALIDATE_INT);
    if ($transId === false || $transId < 1) {
        http_response_code(400);
        exit("Invalid post ID.");
    }
    $deletePost = mysqli_prepare($connect, "DELETE FROM news WHERE id = ?");
    mysqli_stmt_bind_param($deletePost, "i", $transId);
    $remove = mysqli_stmt_execute($deletePost);
}

$highlightPostId = isset($_GET["highlight"]) ? (int) $_GET["highlight"] : 0;

$uploadError = null;
if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($_POST) && empty($_FILES) && !empty($_SERVER["CONTENT_LENGTH"])) {
    $uploadError = "The upload request exceeds the server's " . ini_get("post_max_size") . " request limit.";
}

if (isset($_POST["submit"])) {
    verify_csrf_token();
    $kicker = isset($_POST["kicker"]) && is_string($_POST["kicker"]) ? trim($_POST["kicker"]) : "";
    $title = isset($_POST["title"]) && is_string($_POST["title"]) ? trim($_POST["title"]) : "";
    $cat_id = isset($_POST["cat_id"]) && is_string($_POST["cat_id"]) ? trim($_POST["cat_id"]) : "";
    $rawContent = isset($_POST["content"]) && is_string($_POST["content"]) ? $_POST["content"] : "";
    $content = $purifier->purify($rawContent);

    try {
        $rename = store_uploaded_image(
            isset($_FILES["picture"]) ? $_FILES["picture"] : [],
            __DIR__ . DIRECTORY_SEPARATOR . "pictures"
        );
    } catch (RuntimeException $error) {
        $uploadError = $error->getMessage();
    }

    if ($uploadError === null && $rename !== null) {
        $insertStatement = mysqli_prepare(
            $connect,
            "INSERT INTO news (kicker, title, cat_id, content, picture, date) VALUES (?, ?, ?, ?, ?, NOW())"
        );
        mysqli_stmt_bind_param($insertStatement, "sssss", $kicker, $title, $cat_id, $content, $rename);
        $insert = mysqli_stmt_execute($insertStatement);
        if (!$insert) {
            unlink(__DIR__ . DIRECTORY_SEPARATOR . "pictures" . DIRECTORY_SEPARATOR . $rename);
            die("could not insert " . mysqli_error($connect));
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("includes/head_links.php");?>
</head>

<body style="background-color: white !important;">
    <!-- navbar  -->
    <?php
    include("includes/sidebar.php");
    ?>

    <!-- Page content -->
    <div class="content pt-4">
        <?php include("includes/hamburger.php"); ?>
        <span class="nav-page">Posts</span>
        <div class="container-fluid justify-content-center">
            <div class="row container">
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <h3><?php if ($insert) echo 'Successful'; ?></h3>
                    <?php if ($uploadError !== null): ?>
                        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($uploadError) ?></div>
                    <?php endif; ?>
                    <form action="" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                        <div class="form-group">
                            <label for="kicker">Kicker</label>
                            <input type="text" id="kicker" name="kicker" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" id="title" name="title" class="form-control">
                        </div>
                        <!--- category  --->
                        <?php
                            $cat_select = mysqli_query($connect, "SELECT * FROM category order by id desc") or
                                die("could not select " . mysqli_error($connect));

                            $cat_count = 0;
                            $id = [];
                            $name = [];
                            if (mysqli_num_rows($cat_select) > $cat_count) {
                                while ($row = mysqli_fetch_assoc($cat_select)) {
                                    $id[] = $row["id"];
                                    $name[] = $row["name"];

                                    $cat_count++;
                                }
                            }
                        ?>
                        <div class="form-group">
                            <label for="cat_id">Category</label>
                            <select name="cat_id" id="cat_id" class="form-control">
                                <?php for ($i = 0; $i < $cat_count; $i++): ?>
                                    <option value="<?= htmlspecialchars($name[$i]) ?>"><?= htmlspecialchars($name[$i]) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="form-group mb-4 ">
                            <label for="">Content</label>
                            <textarea name="content" id="content" class="form-control ckeditor"></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label for="picture">upload image</label>
                            <input type="file" id="picture" name="picture" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                        </div>

                        <input type="submit" name="submit" id="submit" class="btn btn-danger">
                    </form>
                </div>
            </div>

            <div class="row mt-5">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <p class="text-danger"><?php if ($remove) echo 'data deleted'; ?></p>
                            <?php
                            $news_select = mysqli_query($connect, "SELECT * FROM news order by id desc") or
                                die("could not select news " . mysqli_error($connect));
                            $sn = 1;
                            ?>
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="scoop-sm-dis">Sn</th>
                                        <th class="scoop-sm-dis">Kicker</th>
                                        <th>Title</th>
                                        <th>context</th>
                                        <th>image</th>
                                        <th>&nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($news_select)): ?>
                                        <tr id="post-<?= (int) $row["id"] ?>" class="<?= (int) $row["id"] === $highlightPostId ? "post-row-active" : "" ?>">
                                            <td class="scoop-sm-dis"><span class="btn snbtn"><?= $sn++ ?></span></td>
                                            <td class="scoop-con scoop-sm-dis"><span class="scoop"><?= ucfirst(htmlspecialchars($row["kicker"])) ?></span></td>
                                            <td><strong><?= ucfirst(htmlspecialchars($row["title"])) ?></strong></td>
                                            <td><a href="update-posts.php?id=<?= (int) $row['id'] ?>" class="text-success"> <i class="fa fa-edit"></i> </a></td>
                                            <td><a href="ed_posts_img.php?id=<?= (int) $row['id'] ?>" class="text-success"> <i class="fa fa-edit"></i></i> </a></td>
                                            <td>
                                                <form method="post" action="posts.php" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                                                    <input type="hidden" name="delete_post_id" value="<?= (int) $row['id'] ?>">
                                                    <button type="submit" class="btn btn-link text-danger p-0" aria-label="Delete post"><i class="fa fa-trash-alt"></i></button>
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
    <script src="ckeditor/ckeditor.js"></script>
</body>

</html>