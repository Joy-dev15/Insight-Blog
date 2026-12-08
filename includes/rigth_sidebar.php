<?php
include("admin/db_connect.php");
global $connect;
?>
<div class="row sticky-top">
          <div class="col-sm-12 ">
            <!-- Recent comments -->
            <div class="mb-4 comment">
              <div class="latest">
                <h4 class="drending-v-h61">NEW COMMENTS</h4>
              </div>
              <?php
              $recentComments = mysqli_query(
                $connect,
                "SELECT post_comments.name, post_comments.comment, post_comments.news_id, news.title
                 FROM post_comments
                 INNER JOIN news ON news.id = post_comments.news_id
                 ORDER BY post_comments.created_at DESC
                 LIMIT 5"
              ) or die("Could not load recent comments: " . mysqli_error($connect));
              ?>
              <?php if (mysqli_num_rows($recentComments) > 0): ?>
                <?php while ($comment = mysqli_fetch_assoc($recentComments)): ?>
                  <div class="latest-p">
                    <p>
                      <strong><?= htmlspecialchars($comment['name']) ?></strong> on
                      <a href="view_post.php?id=<?= (int) $comment['news_id'] ?>#comments" class="latest-p-a"><?= htmlspecialchars($comment['title']) ?></a><br>
                    </p>
                  </div>
                <?php endwhile; ?>
              <?php else: ?>
                <div class="latest-p"><p>No comments yet.</p></div>
              <?php endif; ?>

            </div>
            <!-- trending -->
            <?php include("includes/trending.php"); ?>

            <!-- recent post  -->
            <div class="recent-p-con">
              <div class="recent-p">
                <h4 class="drending-v-h61">LATEST INSIGHTS</h4>
              </div>
              <?php $recent = mysqli_query($connect, "SELECT *FROM news ORDER BY id DESC LIMIT 10")
              or die("could not select recent posts ". mysqli_error($connect));
              while($row = mysqli_fetch_assoc($recent)): ?>
              <a href="view_post.php?id=<?= (int) $row['id'] ?>" class="gen-a">
                <div class="recent-t">
                  <p class="recent-p-content"><?= htmlspecialchars($row['title']) ?></p>
                </div>
              </a>
              <?php endwhile; ?>
            </div>
          </div>
        </div>