<?php
include("admin/db_connect.php");
include("visitor_tracker.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Trending | Insight Blog</title>
    <?php include("includes/head_links.php") ?>
</head>
<body>
    <?php include("includes/header.php") ?>

    <!-- trending -->
  <div class="container mb-5" id="new-posts">
    <div class="row">
      <!-- head  -->
      <div class="col-sm-12 third-b-head mb-3">
        <h4 class="more-trend">Viral Posts</h4>
      </div>
      <!-- first con  -->
      <div class="col-lg-7 col-md-12 col-sm-12 mr-5">
        <div class="main" id="postsContainer">
          <?php $trends = mysqli_query($connect, "SELECT * FROM news WHERE cat_id= 'trending' ORDER BY id DESC LIMIT 10") or
            die("could not select new_posts " . mysqli_error($connect));
            while ($row = mysqli_fetch_assoc($trends)): ?>
            <a href="view_post.php?id=<?= (int) $row['id'] ?>" class="main-a">
              <div class="card-con card-border">
                <div class="new-p">
                  <img width="100%" height="170px" src="admin/pictures/<?= htmlspecialchars($row['picture']) ?>" alt="">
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
        <div class="button-con mb-5">
            <button type="button" id="loadmore" data-category="trending" data-offset="10" class="btn btn-primary btn-lg button mt-2">MORE POSTS</button>
        </div>

      </div>
      <!-- trending  -->
      <div class="col-lg-4 col-md-12 col-sm-12">
        <div class="row sticky-top">
          <?php include("includes/trending.php") ?>
        </div>
      </div>
    </div>
  </div>

    <?php include("includes/footer.php") ?>
    <script src="script.js"></script>
</body>
</html>