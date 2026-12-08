<?php
include("admin/db_connect.php");
$searchTerm = isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : "";
$searchResults = null;

if ($searchTerm !== "") {
    $likeTerm = "%" . $searchTerm . "%";
    $searchStatement = mysqli_prepare(
        $connect,
        "SELECT id, kicker, title, content, picture, cat_id
         FROM news
         WHERE title LIKE ? OR content LIKE ? OR kicker LIKE ? OR cat_id LIKE ?
         ORDER BY id DESC
         LIMIT 50"
    ) or die("Could not prepare search: " . mysqli_error($connect));
    mysqli_stmt_bind_param($searchStatement, "ssss", $likeTerm, $likeTerm, $likeTerm, $likeTerm) or
        die("Could not bind search: " . mysqli_stmt_error($searchStatement));
    mysqli_stmt_execute($searchStatement) or
        die("Could not run search: " . mysqli_stmt_error($searchStatement));
    $searchResults = mysqli_stmt_get_result($searchStatement) or
        die("Could not read search results: " . mysqli_stmt_error($searchStatement));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Search | Insight Blog</title>
    <?php include("includes/head_links.php") ?>
</head>

<body>
    <?php include("includes/header.php") ?>

    <main class="container search-results mb-5">
        <h1>Search Results</h1>
        <?php if ($searchTerm === ""): ?>
            <p>Enter a search term to find posts.</p>
        <?php else: ?>
            <p>Results for <strong><?= htmlspecialchars($searchTerm) ?></strong></p>
            <?php if ($searchResults->num_rows === 0): ?>
                <p>No posts found. Try a different search term.</p>
            <?php else: ?>
                <?php while ($post = mysqli_fetch_assoc($searchResults)):
                    $excerpt = trim(preg_replace('/\s+/', ' ', strip_tags($post["content"])));
                    $words = preg_split('/\s+/', $excerpt);
                    if (count($words) > 40) {
                        $excerpt = implode(' ', array_slice($words, 0, 40)) . '...';
                    }
                    ?>
                    <a class="search-result" href="view_post.php?id=<?= (int) $post["id"] ?>">
                        <?php if ($post["picture"] !== ""): ?>
                            <img src="admin/pictures/<?= htmlspecialchars($post["picture"]) ?>"
                                alt="<?= htmlspecialchars($post["title"]) ?>">
                        <?php endif; ?>
                        <div>
                            <p class="search-result-category">
                                <?= htmlspecialchars($post["kicker"] ?: $post["cat_id"]) ?>
                            </p>
                            <h2><?= htmlspecialchars($post["title"]) ?></h2>
                            <p><?= htmlspecialchars($excerpt) ?></p>
                        </div>
                    </a>
                <?php endwhile; ?>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <?php include("includes/footer.php") ?>
    <script src="script.js"></script>
</body>

</html>
