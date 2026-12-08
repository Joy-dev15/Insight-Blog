<?php
include("db_connect.php");
global $connect;

require_once __DIR__ . "/includes/auth.php";
$currentAdminId = require_admin($connect);
get_csrf_token();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_comment"])) {
    verify_csrf_token();

    $commentId = filter_var($_POST["comment_id"] ?? null, FILTER_VALIDATE_INT);
    if ($commentId === false || $commentId === null || $commentId < 1) {
        http_response_code(400);
        exit("Invalid comment ID.");
    }

    $deleteComment = mysqli_prepare($connect, "DELETE FROM post_comments WHERE id = ?");
    if (!$deleteComment) {
        die("Could not prepare comment deletion: " . mysqli_error($connect));
    }
    mysqli_stmt_bind_param($deleteComment, "i", $commentId);
    if (!mysqli_stmt_execute($deleteComment)) {
        die("Could not delete comment: " . mysqli_stmt_error($deleteComment));
    }

    header("Location: comments.php");
    exit;
}

$comments = mysqli_query(
    $connect,
    "SELECT post_comments.id, post_comments.comment, post_comments.name, post_comments.email,
            post_comments.created_at, news.title
     FROM post_comments
     LEFT JOIN news ON news.id = post_comments.news_id
     ORDER BY post_comments.created_at DESC"
) or die("Could not select comments: " . mysqli_error($connect));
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
        <span class="nav-page">Comments</span>
        <div class="container-fluid justify-content-center mt-4">
            <div class="row container-fluid just">

                <table class="table table-border table-hover">
                    <thead>
                        <tr>
                            <th width="250">Coment</th>
                            <th width="250">Post</th>
                            <th class="comment">Author</th>
                            <th width="150">Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($comments) > 0): ?>
                            <?php while ($comment = mysqli_fetch_assoc($comments)): ?>
                                <tr>
                                    <td><p class="bold"><?= nl2br(htmlspecialchars($comment["comment"])) ?></p></td>
                                    <td><strong class="bold"><?= htmlspecialchars($comment["title"] ?? "Post no longer available") ?></strong></td>
                                    <td>
                                        <div class="con-img-dis">
                                            <div>
                                                <strong class="ml-2 bold"><?= htmlspecialchars($comment["name"]) ?></strong>
                                                <p class="bold"><?= htmlspecialchars($comment["email"]) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="bold"><?= htmlspecialchars(date("M d, Y", strtotime($comment["created_at"]))) ?></td>
                                    <td class="bold">
                                        <form method="post" action="comments.php" onsubmit="return confirm('Are you sure you want to delete this comment?');">
                                            <input type="hidden" name="comment_id" value="<?= (int) $comment["id"] ?>">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                                            <button type="submit" name="delete_comment" value="1" class="btn btn-link text-danger p-0 ml-3" aria-label="Delete comment">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No comments yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>