<?php
include("admin/db_connect.php");
include("visitor_tracker.php");

include("includes/datetime.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Latest Wedding | Insight Blog</title>
    <?php include("includes/head_links.php") ?>
</head>

<body class="category-page">

    <?php include("includes/header.php") ?>

    <!-- wedding  -->
    <div class="container-fluid mb-5">
        <div class="row con-order">

            <!-- wedding con  -->
            <div class="col-lg-8 col-md-12 col-sm-12">
                <div class="row p-3">
                    <!-- wedding items -->
                    <div class="col-lg-4 news-con-order2">
                        <div class="row">
                            <div class="col-sm-12 news-h">WEDDING</div>
                            <?php $newsSelect = mysqli_query($connect, "SELECT * FROM news WHERE cat_id = 'weddings' ORDER BY id DESC LIMIT 3") or
                                die("Could not select wedding: " . mysqli_error($connect));
                            while ($news = mysqli_fetch_assoc($newsSelect)): ?>
                                <a href="view_post.php?id=<?= (int) $news['id'] ?>" class="vid-a">
                                    <div class="trending-content mb-3">
                                        <img class="news-list-image"
                                            src="admin/pictures/<?= htmlspecialchars($news['picture']) ?>"
                                            alt="<?= htmlspecialchars($news['title']) ?>">
                                        <p class="news-p">
                                            <span class="news"><?= htmlspecialchars($news['kicker'] ?: 'WEDDING') ?> /</span>
                                            <span class="news-t">
                                                <?= post_time(($news['date'])) ?>
                                            </span> <br>
                                            <span class="news-text"><?= htmlspecialchars($news['title'] ?: $news['content']) ?></span>
                                        </p>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        </div>
                    </div>
                    <!-- mid con ////// -->
                    <div class="col-lg-8 news-con-order1">
                        <?php
                        $newsMidSelect = mysqli_query($connect, "SELECT * FROM news WHERE cat_id = 'weddings' ORDER BY id DESC LIMIT 1 OFFSET 3") or
                            die("Could not select wedding-mid posts: " . mysqli_error($connect));
                        while ($newsMid = mysqli_fetch_assoc($newsMidSelect)): ?>
                            <a class="sec-a" href="view_post.php?id=<?= (int) $newsMid['id'] ?>">
                                <img class="wedding-feature-image"
                                    src="admin/pictures/<?= htmlspecialchars($newsMid['picture']) ?>"
                                    alt="<?= htmlspecialchars($newsMid['title']) ?>">
                                <p class="mp">
                                    <?= htmlspecialchars($newsMid['kicker'] ?: 'WEDDING') ?>
                                    <span class="m-span"> / <?= post_time($newsMid['date']) ?></span>
                                </p>
                                <p class="news-mp"><?= htmlspecialchars($newsMid['title']) ?></p>
                            </a>
                        <?php endwhile; ?>
                    </div>
                </div>
                <!-- main -->
                <div class="col-lg-10 col-md-12 col-sm-12">
                    <div class="main" id="postsContainer">
                        <?php $trends = mysqli_query($connect, "SELECT * FROM news WHERE cat_id= 'weddings' ORDER BY id DESC LIMIT 5 OFFSET 4") or
                            die("could not select weddings posts " . mysqli_error($connect));
                        while ($row = mysqli_fetch_assoc($trends)): ?>
                            <a href="view_post.php?id=<?= (int) $row['id'] ?>" class="main-a">
                                <div class="card-con card-border">
                                    <div class="new-p">
                                        <img src="admin/pictures/<?= htmlspecialchars($row['picture']) ?>" alt="">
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
                    </div>
                    <?php if (mysqli_num_rows($trends) > 0): ?>
                        <div class="button-con mb-5">
                            <button type="button" id="loadmore" data-category="weddings" data-offset="9" class="btn btn-primary btn-lg button mt-5">MORE POSTS</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- second con  -->
            <div class="col-lg-4 col-md-12 col-sm-12">
                <?php include("includes/rigth_sidebar.php") ?>
            </div>
        </div>
    </div>

    <!-- footer -->
    <?php include("includes/footer.php") ?>



    <script src="script.js"></script>
</body>

</html>