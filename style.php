<?php
include("admin/db_connect.php");
include("visitor_tracker.php");
include("includes/datetime.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Latest Style | Insight Blog</title>
    <?php include("includes/head_links.php") ?>
</head>

<body class="category-page">
    <?php include("includes/header.php") ?>

    <div class="container-fluid mb-5">
        <div class="row con-order">
            <div class="col-lg-8 col-md-12 col-sm-12">
                <div class="row p-3">
                    <!-- style -->
                    <div class="col-lg-4 news-con-order2">
                        <?php $styleSelect = mysqli_query(
                            $connect,
                            "SELECT * FROM news WHERE cat_id = 'style' ORDER BY id DESC LIMIT 3"
                        ) or die("Could not select style posts: " . mysqli_error($connect)); ?>
                        <div class="row">
                            <div class="col-sm-12 news-h">STYLE</div>
                            <?php while ($style = mysqli_fetch_assoc($styleSelect)): ?>
                                <a href="view_post.php?id=<?= (int) $style["id"] ?>" class="vid-a">
                                    <div class="trending-content mb-3">
                                        <img class="news-list-image"
                                            src="admin/pictures/<?= htmlspecialchars($style["picture"]) ?>"
                                            alt="<?= htmlspecialchars($style["title"]) ?>">
                                        <p class="news-p">
                                            <span class="news"><?= htmlspecialchars($style["kicker"] ?: "STYLE") ?> /</span>
                                            <span class="news-t"><?= post_time($style["date"]) ?></span><br>
                                            <span class="news-text"><?= htmlspecialchars($style["title"] ?: $style["content"]) ?></span>
                                        </p>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        </div>
                    </div>
                    <!-- style mid -->
                    <div class="col-lg-8 news-con-order1">
                        <?php
                        $featuredSelect = mysqli_query(
                            $connect,
                            "SELECT * FROM news WHERE cat_id = 'style' ORDER BY id DESC LIMIT 1 OFFSET 3"
                        ) or die("Could not select featured style post: " . mysqli_error($connect));
                        $featured = mysqli_fetch_assoc($featuredSelect);
                        if ($featured): ?>
                            <a class="sec-a" href="view_post.php?id=<?= (int) $featured["id"] ?>">
                                <img class="category-feature-image"
                                    src="admin/pictures/<?= htmlspecialchars($featured["picture"]) ?>"
                                    alt="<?= htmlspecialchars($featured["title"]) ?>">
                                <p class="mp">
                                    <?= htmlspecialchars($featured["kicker"] ?: "STYLE") ?>
                                    <span class="m-span"> / <?= post_time($featured["date"]) ?></span>
                                </p>
                                <p class="news-mp"><?= htmlspecialchars($featured["title"]) ?></p>
                            </a>
                        <?php else: ?>
                            <p class="news-text">No style posts yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- style main -->
                <div class="col-lg-10 col-md-12 col-sm-12">
                    <div class="main" id="postsContainer">
                        <?php
                        $stylePosts = mysqli_query(
                            $connect,
                            "SELECT * FROM news WHERE cat_id = 'style' ORDER BY id DESC LIMIT 5 OFFSET 4"
                        ) or die("Could not select style posts: " . mysqli_error($connect));
                        while ($post = mysqli_fetch_assoc($stylePosts)): ?>
                            <a href="view_post.php?id=<?= (int) $post["id"] ?>" class="main-a">
                                <div class="card-con card-border">
                                    <div class="new-p">
                                        <img src="admin/pictures/<?= htmlspecialchars($post["picture"]) ?>"
                                            alt="<?= htmlspecialchars($post["title"]) ?>">
                                    </div>
                                    <div class="card-sub-con">
                                        <div class="sub-con">
                                            <p class="sub-text"><?= htmlspecialchars(strtoupper($post["kicker"] ?: "STYLE")) ?></p>
                                            <h4 class="card-t"><?= htmlspecialchars($post["title"]) ?></h4>
                                            <?php
                                            $text = strip_tags($post["content"]);
                                            $words = explode(" ", $text);
                                            if (count($words) > 20) {
                                                $text = implode(" ", array_slice($words, 0, 20)) . "...";
                                            }
                                            ?>
                                            <p class="sub-p"><?= htmlspecialchars($text) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    </div>
                    <?php if (mysqli_num_rows($stylePosts) > 0): ?>
                        <div class="button-con mb-5">
                            <button type="button" id="loadmore" data-category="style" data-offset="9"
                                class="btn btn-primary btn-lg button mt-2">MORE POSTS</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4 col-md-12 col-sm-12">
                <?php include("includes/rigth_sidebar.php") ?>
            </div>
        </div>
    </div>

    <?php include("includes/footer.php") ?>
    <script src="script.js"></script>
</body>

</html>