<?php
include("admin/db_connect.php");
global $connect;
$limit = 4;

$offset = isset($_POST["offset"]) ? max(0, (int) $_POST["offset"]) : 10;

if (isset($_POST["category"]) && $_POST["category"] !== "") {
    $category = trim($_POST["category"]);
    $newPostStatement = mysqli_prepare(
        $connect,
        "SELECT * FROM news WHERE cat_id = ? ORDER BY id DESC LIMIT ? OFFSET ?"
    ) or die("Could not prepare category post query: " . mysqli_error($connect));
    mysqli_stmt_bind_param($newPostStatement, "sii", $category, $limit, $offset) or
        die("Could not bind category post query: " . mysqli_stmt_error($newPostStatement));
    mysqli_stmt_execute($newPostStatement) or
        die("Could not load category posts: " . mysqli_stmt_error($newPostStatement));
    $newPost = mysqli_stmt_get_result($newPostStatement) or
        die("Could not read category posts: " . mysqli_stmt_error($newPostStatement));
} else {
    $newPost = mysqli_query($connect, "SELECT * FROM news ORDER BY id DESC LIMIT $limit OFFSET $offset") or
        die("could not select new_posts " . mysqli_error($connect));
}
?>
        <?php while ($row = mysqli_fetch_assoc($newPost)): ?>
            <a href="view_post.php?id=<?= (int) $row['id'] ?>" class="main-a">
                <div class="card-con card-border">
                    <div class="new-p">
                        <img src="admin/pictures/<?= htmlspecialchars($row['picture']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                    </div>
                    <div class=" card-sub-con">
                        <div class=" sub-con">
                            <p class="sub-text"><?= htmlspecialchars(strtoupper($row['kicker'])) ?></p>
                            <h4 class="card-t"><?= htmlspecialchars($row['title']) ?></h4>
                            <?php $text = $row['content'];
                            $words = explode(' ', $text);
                            if (count($words) > 20) {
                                $text = implode(' ', array_slice($words, 0, 20)) . '...';
                            }
                            ?>
                            <p class="sub-p"><?= htmlspecialchars(strip_tags($text)) ?></p>
                        </div>
                    </div>
                </div>
            </a>
        <?php endwhile; ?>
