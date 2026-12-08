<?php
include("admin/db_connect.php");
require_once __DIR__ . "/includes/security.php";
require_once __DIR__ . "/admin/includes/sanitize.php";
start_app_session();

$postId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$postId = $postId && $postId > 0 ? $postId : 0;
$postQuery = mysqli_prepare($connect, "SELECT * FROM news WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($postQuery, "i", $postId);
mysqli_stmt_execute($postQuery);
$postResult = mysqli_stmt_get_result($postQuery);
$post = mysqli_fetch_assoc($postResult);

if (!$post) {
  http_response_code(404);
  ?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <title>Post not found | Insight Blog</title>
    <?php include("includes/head_links.php"); ?>
  </head>
  <body>
    <?php include("includes/header.php"); ?>
    <div class="container py-5 text-center">
      <h1>Post not found</h1>
      <p>The post you clicked does not exist or is no longer available.</p>
      <a class="btn btn-primary" href="index.php">Back to home</a>
    </div>
    <?php include("includes/footer.php"); ?>
  </body>
  </html>
  <?php
  exit;
}

if (empty($_SESSION["like_token"])) {
  $_SESSION["like_token"] = bin2hex(random_bytes(32));
}
$likeToken = hash("sha256", $_SESSION["like_token"]);
$feedback = '';
$feedbackType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  verify_csrf_token();
  if ($_POST['action'] === 'comment') {
    $name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $comment = isset($_POST['comment']) && is_string($_POST['comment']) ? trim($_POST['comment']) : '';

    if ($name === '' || $email === '' || $comment === '') {
      $feedback = 'Please complete every comment field.';
      $feedbackType = 'danger';
    } elseif (strlen($name) > 100 || strlen($email) > 255 || strlen($comment) > 2000) {
      $feedback = 'One or more comment fields exceed the allowed length.';
      $feedbackType = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $feedback = 'Please enter a valid email address.';
      $feedbackType = 'danger';
    } else {
      $insertComment = mysqli_prepare($connect, "INSERT INTO post_comments (news_id, name, email, comment) VALUES (?, ?, ?, ?)");
      mysqli_stmt_bind_param($insertComment, "isss", $postId, $name, $email, $comment);
      if (mysqli_stmt_execute($insertComment)) {
        header("Location: view_post.php?id=" . $postId . "#comments");
        exit;
      }
      $feedback = 'Your comment could not be submitted.';
      $feedbackType = 'danger';
    }
  }

  if ($_POST['action'] === 'like') {
    $insertLike = mysqli_prepare($connect, "INSERT IGNORE INTO post_likes (news_id, visitor_token) VALUES (?, ?)");
    mysqli_stmt_bind_param($insertLike, "is", $postId, $likeToken);
    mysqli_stmt_execute($insertLike);
    header("Location: view_post.php?id=" . $postId);
    exit;
  }

  if ($_POST['action'] === 'unlike') {
    $deleteLike = mysqli_prepare($connect, "DELETE FROM post_likes WHERE news_id = ? AND visitor_token = ?");
    mysqli_stmt_bind_param($deleteLike, "is", $postId, $likeToken);
    mysqli_stmt_execute($deleteLike);
    header("Location: view_post.php?id=" . $postId);
    exit;
  }
}

$commentCountResult = mysqli_query($connect, "SELECT COUNT(*) AS total FROM post_comments WHERE news_id = " . $postId);
$commentCount = (int) mysqli_fetch_assoc($commentCountResult)['total'];

$likeCountResult = mysqli_query($connect, "SELECT COUNT(*) AS total FROM post_likes WHERE news_id = " . $postId);
$likeCount = (int) mysqli_fetch_assoc($likeCountResult)['total'];

$likedResult = mysqli_prepare($connect, "SELECT id FROM post_likes WHERE news_id = ? AND visitor_token = ? LIMIT 1");
mysqli_stmt_bind_param($likedResult, "is", $postId, $likeToken);
mysqli_stmt_execute($likedResult);
$liked = mysqli_stmt_get_result($likedResult)->num_rows > 0;

$showAllComments = isset($_GET['all_comments']) && $_GET['all_comments'] === '1';
$commentLimit = $showAllComments ? '' : ' LIMIT 3';
$commentsQuery = mysqli_prepare($connect, "SELECT name, comment, created_at FROM post_comments WHERE news_id = ? ORDER BY created_at DESC" . $commentLimit);
mysqli_stmt_bind_param($commentsQuery, "i", $postId);
mysqli_stmt_execute($commentsQuery);
$comments = mysqli_stmt_get_result($commentsQuery);

$relatedQuery = mysqli_prepare($connect, "SELECT id, title, picture FROM news WHERE id <> ? ORDER BY id DESC LIMIT 3");
mysqli_stmt_bind_param($relatedQuery, "i", $postId);
mysqli_stmt_execute($relatedQuery);
$relatedPosts = mysqli_stmt_get_result($relatedQuery);

$postDate = $post['date'] ? date('F j, Y', strtotime($post['date'])) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title><?= htmlspecialchars($post['title']) ?> | Insight Blog</title>
  <?php include("includes/head_links.php"); ?>
</head>
<body>
  <?php include("includes/header.php"); ?>

  <section class="container-fluid justify-content-center">
    <div class="row">
      <div class="col-lg-8 col-md-12 col-sm-12">
        <article class="ln-first-sec p-3">
          <?php if ($post['kicker']): ?>
            <p class="scoop"><?= htmlspecialchars($post['kicker']) ?></p>
          <?php endif; ?>
          <h1 class="heading"><?= htmlspecialchars($post['title']) ?></h1>

          <?php if ($postDate): ?>
            <p class="t-con">Published <?= htmlspecialchars($postDate) ?> on Insight Blog</p>
          <?php endif; ?>

          <?php if ($post['picture']): ?>
            <div class="ln-img-con">
              <img src="admin/pictures/<?= htmlspecialchars($post['picture']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
            </div>
          <?php endif; ?>

          <div class="img-cap"><?= $purifier->purify($post['content']) ?></div>

          <div class="post-actions" aria-label="Post reactions">
            <form method="post" class="like-form">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
              <input type="hidden" name="action" value="<?= $liked ? 'unlike' : 'like' ?>">
              <button type="submit" class="heart-button<?= $liked ? ' liked' : '' ?>" aria-label="<?= $liked ? 'Unlike this post' : 'Like this post' ?>">
                <i class="<?= $liked ? 'fas' : 'far' ?> fa-heart"></i>
                <span><?= $likeCount ?> <?= $likeCount === 1 ? 'Like' : 'Likes' ?></span>
              </button>
            </form>
            <span class="comment-total"><i class="far fa-comment"></i> <?= $commentCount ?> <?= $commentCount === 1 ? 'Comment' : 'Comments' ?></span>
          </div>

          <section class="comments-section" id="comments">
            <h3>Comments <span><?= $commentCount ?></span></h3>

            <?php if ($feedback): ?>
              <div class="alert alert-<?= htmlspecialchars($feedbackType) ?>" role="alert"><?= htmlspecialchars($feedback) ?></div>
            <?php endif; ?>

            <form method="post" class="comment-form">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
              <input type="hidden" name="action" value="comment">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="commentName">Name</label>
                  <input id="commentName" name="name" type="text" class="form-control" maxlength="100" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="commentEmail">Email</label>
                  <input id="commentEmail" name="email" type="email" class="form-control" maxlength="255" required>
                </div>
              </div>
              <div class="mb-3">
                <label for="commentText">Comment</label>
                <textarea id="commentText" name="comment" class="form-control" rows="4" maxlength="2000" required></textarea>
              </div>
              <button type="submit" class="btn com-btn">Post Comment</button>
            </form>

            <div class="comment-list">
              <?php if (mysqli_num_rows($comments) === 0): ?>
                <p class="no-comments">No comments yet. Be the first to comment.</p>
              <?php else: ?>
                <?php while ($comment = mysqli_fetch_assoc($comments)): ?>
                  <div class="comment-item">
                    <div class="comment-avatar"><?= htmlspecialchars(strtoupper(substr($comment['name'], 0, 1))) ?></div>
                    <div>
                      <strong><?= htmlspecialchars($comment['name']) ?></strong>
                      <small><?= date('F j, Y g:i A', strtotime($comment['created_at'])) ?></small>
                      <p><?= nl2br(htmlspecialchars($comment['comment'])) ?></p>
                    </div>
                  </div>
                <?php endwhile; ?>
              <?php endif; ?>
            </div>

            <?php if (!$showAllComments && $commentCount > 3): ?>
              <a class="view-comments" href="view_post.php?id=<?= $postId ?>&amp;all_comments=1#comments">
                View all <?= $commentCount ?> comments
              </a>
            <?php elseif ($showAllComments && $commentCount > 3): ?>
              <a class="view-comments" href="view_post.php?id=<?= $postId ?>#comments">Show fewer comments</a>
            <?php endif; ?>
          </section>

          <?php if (mysqli_num_rows($relatedPosts)): ?>
            <div class="ref"><h3>You may like</h3><div></div></div>
            <div class="may-like-carousel">
              <button class="may-like-control may-like-prev" type="button" aria-label="Previous related posts">&#8249;</button>
              <section class="may-like" aria-label="Related posts" tabindex="0">
                <?php while ($related = mysqli_fetch_assoc($relatedPosts)): ?>
                  <a class="may-like-item" href="view_post.php?id=<?= (int) $related['id'] ?>">
                    <?php if ($related['picture']): ?>
                      <div><img height="200px" width="100%" src="admin/pictures/<?= htmlspecialchars($related['picture']) ?>" alt=""></div>
                    <?php endif; ?>
                    <p><?= htmlspecialchars($related['title']) ?></p>
                  </a>
                <?php endwhile; ?>
              </section>
              <button class="may-like-control may-like-next" type="button" aria-label="Next related posts">&#8250;</button>
            </div>
          <?php endif; ?>
        </article>
      </div>

      <div class="col-lg-4 col-md-12 col-sm-12">
        <?php include("includes/rigth_sidebar.php"); ?>
      </div>
    </div>
  </section>

  <?php include("includes/footer.php"); ?>
  <script>
    const relatedTrack = document.querySelector(".may-like");

    if (relatedTrack) {
      const previousButton = document.querySelector(".may-like-prev");
      const nextButton = document.querySelector(".may-like-next");

      const updateRelatedControls = () => {
        const maxScroll = relatedTrack.scrollWidth - relatedTrack.clientWidth;
        previousButton.disabled = relatedTrack.scrollLeft <= 1;
        nextButton.disabled = relatedTrack.scrollLeft >= maxScroll - 1;
      };

      const scrollRelated = (direction) => {
        const item = relatedTrack.querySelector(".may-like-item");
        const gap = Number.parseFloat(getComputedStyle(relatedTrack).columnGap) || 0;
        relatedTrack.scrollBy({
          left: direction * (item.getBoundingClientRect().width + gap),
          behavior: "smooth"
        });
      };

      previousButton.addEventListener("click", () => scrollRelated(-1));
      nextButton.addEventListener("click", () => scrollRelated(1));
      relatedTrack.addEventListener("scroll", updateRelatedControls);
      window.addEventListener("resize", updateRelatedControls);
      updateRelatedControls();
    }
  </script>
</body>
</html>
