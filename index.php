<?php
include("admin/db_connect.php");
include("visitor_tracker.php");

$kicker_select = mysqli_query($connect, "SELECT * FROM news ORDER BY id DESC LIMIT 9") or
  die("could not select news " . mysqli_error($connect));


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Home | Insight Blog</title>
  <?php include("includes/head_links.php") ?>
</head>

<body>

  <?php include("includes/header.php") ?>

  <!-- first block  -->
  <div class="container-fluid mb-5 home-top-border">
    <div class="row order-con">


      <!-- first block third section  -->
      <div class="col-lg-4 col-md-6 col-sm-12 third">
        <div class="row sticky-top">
          <!-- latest  -->
          <div class="col-sm-12 first-sec mb-3 ">
            <div class="section-accent section-accent-lg"></div>
            <h4 style="font-size: 27px;font-weight:900;">NEW INSIGHTS</h4>
            <div class="section-accent section-accent-lg"></div>
          </div>
          <!-- bd  -->
          <?php while ($row = mysqli_fetch_assoc($kicker_select)): ?>
            <div class="col-sm-12 third-sec">
              <a style="padding-top: 0.5rem;" class="third-sec-p" href="view_post.php?id=<?= (int) $row['id'] ?>">
                <p class="P first-sec-a"><?= htmlspecialchars($row["title"]) ?></p>
              </a>
            </div>
          <?php endwhile; ?>
          <!-- more latest -->
          <div class="col-sm-12" style="text-align: right;">
            <a href="index.php#new-posts" class="latest-stories">MORE NEW INSIGHTS <i class="fa fa-long-arrow-alt-right"></i></a>
          </div>

        </div>
      </div>
      <!-- first block second section  -->
      <div class="col-lg-4 col-md-6 col-sm-12 second">

        <?php $st1_select = mysqli_query($connect, "SELECT * FROM news WHERE cat_id = 'social_trends1' ORDER BY id DESC LIMIT 1") or
          die("could not select social_trends1 " . mysqli_error($connect));
        $st1_row = mysqli_fetch_assoc($st1_select); ?>

        <div class="row">
          <!-- first -->
          <div class="col-sm-12 second-sec pb-1 mb-5 first-sec-a">
            <a href="view_post.php?id=<?= (int) $st1_row['id'] ?>">
              <img src="admin/pictures/<?= htmlspecialchars($st1_row['picture']) ?>" alt="">
              <p class="second-sec-p"></p>
              <span class="mb-4"><?= htmlspecialchars($st1_row['title']) ?></span>
            </a>
          </div>
          <!-- second -->
          <?php $st2_select = mysqli_query($connect, "SELECT * FROM news WHERE cat_id = 'social_trends2' ORDER BY id DESC LIMIT 1") or
            die("could not select social_trends2 " . mysqli_error($connect));
          $st2Data = mysqli_fetch_assoc($st2_select); ?>
          <div class="col-sm-12 second-sec second-sec-hgt">
            <a class="sec-a first-sec-a" href="view_post.php?id=<?= (int) $st2Data['id'] ?>">
              <img class="social-trend2" src="admin/pictures/<?= htmlspecialchars($st2Data['picture']) ?>" alt="">
              <p class="sec-p p-3"><?= htmlspecialchars($st2Data['title']) ?></p>
            </a>
          </div>
        </div>
      </div>
      <!-- first block first section  -->
      <div class="col-lg-4 col-md-6 col-sm-12 first">
        <div class="row">
          <!-- trending -->
          <div class="col-sm-12 first-sec mb-3 ">
            <h4 class="trd">VIRAL INSIGHTS</h4>
          </div>

          <!-- first  -->
          <?php
          $trendSelect = mysqli_query($connect, "SELECT * FROM news WHERE cat_id = 'trending' ORDER BY id DESC LIMIT 3") or
            die("error while selecting trends " . mysqli_error($connect));
          $news_count = 0;
          $image = [];
          $title = [];
          $ids = [];
          if (mysqli_num_rows($trendSelect)) {
            while ($row = mysqli_fetch_assoc($trendSelect)) {
              $image[] = $row["picture"];
              $title[] = $row["title"];
              $ids[] = (int) $row["id"];
              $news_count++;
            }
          }
          ?>
          <div class="col-sm-12 img-sec">
            <?php for ($i = 0; $i < $news_count; $i++): ?>
              <div class="first-sec-b-bottom mb-3">
                <a class="first-sec-a sep" href="view_post.php?id=<?= (int) $ids[$i] ?>">
                  <img class="first-img mb-1" src="admin/pictures/<?= htmlspecialchars($image[$i]) ?>" alt="">
                  <p><?php if (isset($title)) {
                        echo (htmlspecialchars($title[$i]));
                      } ?></p>
                </a>
              </div>
            <?php endfor; ?>
          </div>

        </div>
        <div class="row">
          <div class="col-sm-12" style="text-align: right;">
            <a href="more_trends.php" class="more-trending">MORE VIRAL INSIGHTS
              <i style="margin-left: 10px;" class="fa fa-long-arrow-alt-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- second block  -->
  <section class="container-fluid pt-5 pb-5 spots-con">
    <div class="row">
      <div class="container">
        <div class="row">
          <!-- weddings -->
          <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="row spot-row">
              <div class="col-sm-12 second-sec-f-col">
                <a href="">VIRAL WEDDINGS</a>
              </div>
            </div>
            <?php $sweet_spot = mysqli_query($connect, "SELECT * FROM news WHERE cat_id= 'weddings' ORDER BY id DESC LIMIT 1") or
              die("could not select sweet_spot " . mysqli_error($connect));
            $sweetspotData = mysqli_fetch_assoc($sweet_spot); ?>
            <div class="row">
              <div class="col-sm-12">
                <div class="card" style="width:100%">
                  <a class="spot-card-link" href="view_post.php?id=<?= (int) $sweetspotData['id'] ?>">
                    <img class="card-img-top" height="370px" src="admin/pictures/<?= htmlspecialchars($sweetspotData['picture']) ?>" alt="Card image">
                    <div class="card-body">
                      <p class="card-text sweet-spot"><?= htmlspecialchars($sweetspotData['title']) ?></p>
                    </div>
                  </a>
                </div>
              </div>
            </div>
            <div class="row spot-row">
              <div class="col-sm-12 mt-2">
                <a class="spot-more" href="">
                  MORE VIRAL WEDDINGS <i class="fa fa-long-arrow-alt-right"></i>
                </a>
              </div>
            </div>
          </div>
          <!-- music  -->
          <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="row spot-row">
              <div class="col-sm-12 second-sec-f-col">
                <a href="">TRENDING MUSIC</a>
              </div>
            </div>
            <div class="row">
              <?php $event_select = mysqli_query($connect, "SELECT * FROM news WHERE cat_id= 'music' ORDER BY id DESC LIMIT 1") or
                die("could not select events " . mysqli_error($connect));
              $eventsData = mysqli_fetch_assoc($event_select); ?>
              <div class="col-sm-12">
                <div class="card" style="width:100%">
                  <a class="spot-card-link" href="view_post.php?id=<?= (int) $eventsData['id'] ?>">
                    <img class="card-img-top" height="370px" src="admin/pictures/<?= htmlspecialchars($eventsData['picture']) ?>" alt="Card image">
                    <div class="card-body">
                      <p class="card-text events"><?= htmlspecialchars($eventsData['title']) ?></p>
                    </div>
                  </a>
                </div>
              </div>
            </div>
            <div class="row spot-row">
              <div class="col-sm-12 mt-2">
                <a class="spot-more" href="">
                  MORE TRENDING MISICS <i class="fa fa-long-arrow-alt-right"></i>
                </a>
              </div>
            </div>
          </div>
          <!-- events -->
          <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="row spot-row">
              <div class="col-sm-12 second-sec-f-col">
                <a href="">LATEST EVENTS</a>
              </div>
            </div>
            <div class="row">
              <?php $bn_select = mysqli_query($connect, "SELECT * FROM news WHERE cat_id= 'events' ORDER BY id DESC LIMIT 1") or
                die("could not select BN20 " . mysqli_error($connect));
              $bnData = mysqli_fetch_assoc($bn_select); ?>
              <div class="col-sm-12">
                <div class="card" style="width:100%">
                  <a class="spot-card-link" href="view_post.php?id=<?= (int) $bnData['id'] ?>">
                    <img class="card-img-top" height="370px" src="admin/pictures/<?= htmlspecialchars($bnData['picture']) ?>" alt="Card image">
                    <div class="card-body">
                      <p class="card-text bn20"><?= htmlspecialchars($bnData["title"]) ?></p>
                    </div>
                  </a>
                </div>
              </div>
            </div>
            <div class="row spot-row">
              <div class="col-sm-12 mt-2">
                <a class="spot-more" href="">
                  MORE LATEST EVENTS <i class="fa fa-long-arrow-alt-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- new posts  -->
  <div class="container-fluid mb-5" id="new-posts">
    <div class="row">
      <!-- head  -->
      <div class="col-sm-12 third-b-head mb-3">
        <h4 style="font-weight: bold;">NEW POSTS</h4>
      </div>
      <!-- first con  -->
      <div class="col-lg-7 col-md-12 col-sm-12 mr-5">
        <div class="main" id="postsContainer">
          <?php $newPost = mysqli_query($connect, "SELECT * FROM news ORDER BY id DESC LIMIT 10") or
            die("could not select new_posts " . mysqli_error($connect));
            while ($row = mysqli_fetch_assoc($newPost)): ?>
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
        </div>
        <div class="button-con"><button type="button" id="loadmore" data-offset="10" class="btn btn-primary btn-lg button mt-2">MORE POSTS</button></div>

      </div>
      <!-- second con  -->
      <div class="col-lg-4 col-md-12 col-sm-12">
        <?php include("includes/rigth_sidebar.php") ?>
      </div>
    </div>
  </div>

  <!-- explore -->
  <div class="container-fluid bg-color mb-5">
    <div class="row ">

      <div class="col-sm-12 explore-h-dis mb-5">
        <H4 class="explore-dis-h4">DIVE IN:</H4>
      </div>

      <div class="col-sm-12 explore-dis">
        <div class="img-con explore-divs">
          <?php $features = mysqli_query($connect, "SELECT * FROM news WHERE kicker= 'features'
            ORDER BY id DESC LIMIT 1") or die("could not select features " . mysqli_error($connect));
            $fResult = mysqli_fetch_assoc($features); ?>
          <a href="view_post.php?id=<?= (int) $fResult['id'] ?>">
            <img src="admin/pictures/<?= htmlspecialchars($fResult['picture']) ?>" alt="">
            <p class="explore-p"><?= htmlspecialchars(strtoupper($fResult['kicker'])) ?></p>
            <div class="explore-empty"></div>
          </a>
        </div>
        <div class="img-con explore-divs">
          <?php $bnTv = mysqli_query($connect, "SELECT * FROM news WHERE kicker= 'style'
          ORDER BY id DESC LIMIT 1") or die("could not select features " . mysqli_error($connect));
          $bResult = mysqli_fetch_assoc($bnTv); ?>
          <a href="view_post.php?id=<?= (int) $bResult['id'] ?>">
          <img src="admin/pictures/<?= htmlspecialchars($bResult['picture']) ?>" alt="">
          <p class="explore-p"><?= htmlspecialchars(strtoupper($bResult['kicker'])) ?></p>
          <div class="explore-empty"></div>
          </a>
        </div>
        <div class="img-con explore-divs">
          <?php $exploreSelect = mysqli_query($connect, "SELECT * FROM news WHERE kicker= 'events'
          ORDER BY id DESC LIMIT 1") or die("could not select events " . mysqli_error($connect));
          $eventRow = mysqli_fetch_assoc($exploreSelect); ?>
          <a href="view_post.php?id=<?= (int) $eventRow['id'] ?>">
          <img src="admin/pictures/<?= htmlspecialchars($eventRow['picture']) ?>" alt="">
          <p class="explore-p"><?= htmlspecialchars(strtoupper($eventRow['kicker'])) ?></p>
          <div class="explore-empty"></div>
          </a>
        </div>
        <div class="img-con explore-divs">
          <?php $careerSelect = mysqli_query($connect, "SELECT * FROM news WHERE kicker= 'career'
          ORDER BY id DESC LIMIT 1") or die("could not select careers " . mysqli_error($connect));
          $careerResult = mysqli_fetch_assoc($careerSelect); ?>
          <a href="view_post.php?id=<?= (int) $careerResult['id'] ?>">
          <img src="admin/pictures/<?= htmlspecialchars($careerResult['picture']) ?>" alt="">
          <p class="explore-p"><?= htmlspecialchars(strtoupper($careerResult['kicker'])) ?></p>
          <div class="explore-empty"></div>
          </a>
        </div>

      </div>


    </div>
  </div>

  <!-- footer -->
  <?php include("includes/footer.php"); ?>

  <script src="script.js"></script>
</body>
</html>