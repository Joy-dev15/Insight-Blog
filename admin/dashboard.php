<?php
include("db_connect.php");
global $connect;

require_once __DIR__ . "/includes/auth.php";
$currentAdminId = require_admin($connect);


$dailyPosts = [];
$dailyVisits = [];
$dailyComments = [];
$dailyLikes = [];
$chartLabels = [];

for ($i = 19; $i >= 0; $i--) {
    $day = date("Y-m-d", strtotime("-$i days"));
    $chartLabels[] = date("M j", strtotime($day));
    $dailyPosts[$day] = 0;
    $dailyVisits[$day] = 0;
    $dailyComments[$day] = 0;
    $dailyLikes[$day] = 0;
}

$postTrend = mysqli_query(
    $connect,
    "SELECT DATE(`date`) AS day, COUNT(*) AS total
     FROM news
     WHERE `date` >= CURDATE() - INTERVAL 19 DAY
       AND `date` < CURDATE() + INTERVAL 1 DAY
     GROUP BY DATE(`date`)"
) or die("Could not load post chart data: " . mysqli_error($connect));

while ($row = mysqli_fetch_assoc($postTrend)) {
    if (isset($dailyPosts[$row["day"]])) {
        $dailyPosts[$row["day"]] = (int) $row["total"];
    }
}

$visitorTrend = mysqli_query(
    $connect,
    "SELECT visit_date AS day, SUM(page_views) AS total
     FROM visitors
     WHERE visit_date >= CURDATE() - INTERVAL 19 DAY
       AND visit_date <= CURDATE()
     GROUP BY visit_date"
) or die("Could not load visitor chart data: " . mysqli_error($connect));

while ($row = mysqli_fetch_assoc($visitorTrend)) {
    if (isset($dailyVisits[$row["day"]])) {
        $dailyVisits[$row["day"]] = (int) $row["total"];
    }
}

$commentTrend = mysqli_query(
    $connect,
    "SELECT DATE(created_at) AS day, COUNT(*) AS total
     FROM post_comments
     WHERE created_at >= CURDATE() - INTERVAL 19 DAY
       AND created_at < CURDATE() + INTERVAL 1 DAY
     GROUP BY DATE(created_at)"
) or die("Could not load comment chart data: " . mysqli_error($connect));

while ($row = mysqli_fetch_assoc($commentTrend)) {
    if (isset($dailyComments[$row["day"]])) {
        $dailyComments[$row["day"]] = (int) $row["total"];
    }
}

$likeTrend = mysqli_query(
    $connect,
    "SELECT DATE(created_at) AS day, COUNT(*) AS total
     FROM post_likes
     WHERE created_at >= CURDATE() - INTERVAL 19 DAY
       AND created_at < CURDATE() + INTERVAL 1 DAY
     GROUP BY DATE(created_at)"
) or die("Could not load likes chart data: " . mysqli_error($connect));

while ($row = mysqli_fetch_assoc($likeTrend)) {
    if (isset($dailyLikes[$row["day"]])) {
        $dailyLikes[$row["day"]] = (int) $row["total"];
    }
}

$sortedPosts = $dailyPosts;
arsort($sortedPosts);

$doughnutLabels = [];
$doughnutData = [];

foreach ($sortedPosts as $day => $total) {
    $doughnutLabels[] = date("M j", strtotime($day));
    $doughnutData[] = $total;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("includes/head_links.php"); ?>
</head>

<body>
    <!-- navbar  -->
    <?php
    include("includes/sidebar.php");
    ?>
    <!-- Page content -->
    <div class="content pt-4">
        <?php include("includes/hamburger.php"); ?>
        <span class="nav-page">Dashboard</span>
        <div class="container-fluid mt-3">
            <div class="row justify-content-center">
                <div class="col-sm-12 mt-2 mb-4 container-fluid">
                    <div class="row total-a-con ">
                        <?php
                        $count_posts = mysqli_query($connect, "SELECT COUNT(*) AS total FROM news") or
                            die("could not select " . mysqli_error($connect));
                        $postCount = mysqli_fetch_assoc($count_posts);
                        ?>
                        <div class="trouble"><span><i class="fas fa-clipboard-list"></i>Posts</span> <span class="num" data-count="<?= (int) $postCount["total"] ?>">0</span></div>
                        <?php
                        $count_category = mysqli_query($connect, "SELECT COUNT(*) AS total FROM category") or
                            die("could not select " . mysqli_error($connect));
                        $categoryCount = mysqli_fetch_assoc($count_category)
                        ?>
                        <div class="trouble"><span><i class="fa fa-clipboard-list"></i>Categories</span> <span class="num" data-count="<?= (int) $categoryCount["total"] ?>">0</span></div>
                        <?php
                        $count_comments = mysqli_query($connect, "SELECT COUNT(*) AS total FROM post_comments") or
                            die("could not select " . mysqli_error($connect));
                        $commentsCount = mysqli_fetch_assoc($count_comments);
                        ?>
                        <div class="trouble trouble-remove"><span><i class="fas fa-comment-dots"></i>Comments</span> <span class="num" data-count="<?= (int) $commentsCount["total"] ?>">0</span></div>

                        <?php
                        $count_visitors = mysqli_query(
                            $connect,
                            "SELECT COALESCE(SUM(page_views), 0) AS total FROM visitors"
                        ) or
                            die("could not select " . mysqli_error($connect));
                        $visitorsCount = mysqli_fetch_assoc($count_visitors)
                        ?>
                        <div class="trouble"><span><i class="fas fa-eye"></i>Page views</span> <span class="num" data-count="<?= (int) $visitorsCount["total"] ?>">0</span></div>
                    </div>
                </div>

                <div class="col-sm-12 container-fluid chart row mt-5">
                    <div class="col-lg-6 col-md-12 col-sm-12 mb-3">
                        <h5>Posts and page views for the last 20 days</h5>
                        <div style="height: 320px;">
                            <canvas id="activityChart"></canvas>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12 col-sm-12 mb-3 doughnut">
                        <h5>Posts by day from highest to lowest</h5>
                        <div style="height: 320px;">
                            <canvas id="postsDoughnut"></canvas>
                        </div>
                    </div>
                </div>

                <!-- recent posts -->
                <div class="row container-fluid mt-3 justify-content-center">
                    <div class="col-sm-12">
                        <h4 class="pt-2 pb-2 pl-2">Recent posts</h4>
                        <?php
                        $news_select = mysqli_query($connect, "SELECT * FROM news order by id desc LIMIT 200") or
                            die("could not select news " . mysqli_error($connect));
                        ?>
                        <table class="table table-border table-hover">
                            <thead>
                                <tr>
                                    <th class="dash-img-col">Image</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th class="remove">Content</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($news_select)): ?>
                                    <tr>
                                        <td class="dash-img-col"><img class="dash-img-dis" src="pictures/<?= htmlspecialchars($row["picture"]) ?>" alt=""></td>
                                        <td><strong><a class="text-dark" href="posts.php?highlight=<?= (int) $row["id"] ?>#post-<?= (int) $row["id"] ?>"><?= htmlspecialchars($row["title"]) ?></a></strong></td>
                                        <td><?= htmlspecialchars($row["cat_id"]) ?></td>
                                        <td class="dash-con remove"><?= htmlspecialchars(strip_tags($row["content"])) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        const safeJsonFlags = <?= JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP ?>;

        new Chart(document.getElementById("activityChart"), {
            type: "line",
            data: {
                labels: <?= json_encode($chartLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
                datasets: [{
                        label: "Posts",
                        data: <?= json_encode(array_values($dailyPosts)) ?>,
                        borderColor: "rgb(255, 99, 71)",
                        backgroundColor: "rgba(255, 99, 71, 0.15)",
                        tension: 0.3
                    },
                    {
                        label: "Page views",
                        data: <?= json_encode(array_values($dailyVisits)) ?>,
                        borderColor: "rgb(54, 162, 235)",
                        backgroundColor: "rgba(54, 162, 235, 0.15)",
                        tension: 0.3
                    },
                    {
                        label: "Comments",
                        data: <?= json_encode(array_values($dailyComments)) ?>,
                        borderColor: "rgb(153, 102, 255)",
                        backgroundColor: "rgba(153, 102, 255, 0.15)",
                        tension: 0.3
                    },
                    {
                        label: "Likes",
                        data: <?= json_encode(array_values($dailyLikes)) ?>,
                        borderColor: "rgb(75, 192, 112)",
                        backgroundColor: "rgba(75, 192, 112, 0.15)",
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById("postsDoughnut"), {
            type: "doughnut",
            data: {
                labels: <?= json_encode($doughnutLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
                datasets: [{
                    label: "Posts",
                    data: <?= json_encode($doughnutData) ?>,
                    backgroundColor: [
                        "#e63946", "#f4a261", "#e9c46a", "#2a9d8f",
                        "#457b9d", "#8d5fd3", "#a8dadc"
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        document.querySelectorAll(".num[data-count]").forEach((element) => {
        const target = Number.parseInt(element.dataset.count, 10);

        if (!Number.isFinite(target)) {
            return;
        }

        const duration = 1000;
        const startTime = performance.now();

        function animateCount(currentTime) {
            const progress = Math.min((currentTime - startTime) / duration, 1);
            const easedProgress = 1 - Math.pow(1 - progress, 3);

            element.textContent = Math.floor(target * easedProgress).toLocaleString();

            if (progress < 1) {
                requestAnimationFrame(animateCount);
            }
        }

        requestAnimationFrame(animateCount);
        });
</script>
</body>

</html>