<?php
include ("db_connect.php");
global $connect;

require_once "includes/sanitize.php";

require_once __DIR__ . "/includes/auth.php";
$currentAdminId = require_admin($connect);

$transId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$transId || $transId < 1) {
    http_response_code(400);
    exit("Invalid post ID.");
}

$selectStatement = mysqli_prepare($connect, "SELECT id, kicker, title, cat_id, content FROM news WHERE id = ?");
mysqli_stmt_bind_param($selectStatement, "i", $transId);
mysqli_stmt_execute($selectStatement);
$result = mysqli_stmt_get_result($selectStatement);

if (!$result || !($post = mysqli_fetch_assoc($result))) {
    http_response_code(404);
    exit("Post not found.");
}
$id = (int) $post["id"];
$kicker = $post["kicker"];
$title = $post["title"];
$cat_id = $post["cat_id"];
$content = $post["content"];

if(isset($_POST["submit"])){
    verify_csrf_token();
    $edKicker = isset($_POST["kicker"]) && is_string($_POST["kicker"]) ? trim($_POST["kicker"]) : "";
    $edTitle = isset($_POST["title"]) && is_string($_POST["title"]) ? trim($_POST["title"]) : "";
    $edCat_id = isset($_POST["cat_id"]) && is_string($_POST["cat_id"]) ? trim($_POST["cat_id"]) : "";
    $rawContent = isset($_POST["content"]) && is_string($_POST["content"]) ? $_POST["content"] : "";
    $edContent = $purifier->purify($rawContent);

    $updateStatement = mysqli_prepare(
        $connect,
        "UPDATE news SET kicker = ?, title = ?, cat_id = ?, content = ? WHERE id = ?"
    );
    mysqli_stmt_bind_param($updateStatement, "ssssi", $edKicker, $edTitle, $edCat_id, $edContent, $transId);
    $update = mysqli_stmt_execute($updateStatement);

    if($update){ echo "successful"; }
    if($update){header("location: posts.php");}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("includes/head_links.php");?>
</head>
<body>
    <a class=" nav-link text-dark" href="posts.php"><h6><i class="fa fa-arrow-left mr-2"></i>Back</h6></a>
     <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <h3><?php if(isset($update)) echo "successful"; ?></h3>
                <form action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                    <div class="form-group">
                        <label for="kicker">Kicker</label>
                        <input type="text" id= "kicker" name="kicker" value="<?= htmlspecialchars($kicker) ?>" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="">Title</label>
                        <input type="text" id= "name" name="title" value="<?= htmlspecialchars($title) ?>" class="form-control">
                    </div>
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
                                    <option value="<?= htmlspecialchars($name[$i])?>"
                                    <?php if($name[$i] == $cat_id) echo "selected"; ?>><?= htmlspecialchars($name[$i]) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                    <div class="form-group">
                        <label for="content">Content</label>
                        <textarea name="content" id="content" class="form-control ckeditor"><?= htmlspecialchars($content) ?></textarea>
                    </div>
                    <input type="submit" name="submit" id="submit" class="btn btn-danger">
                </form>
            </div>
        </div>
     </div>

     <script src="ckeditor/ckeditor.js"></script>
</body>
</html>