  <?php
  include("db_connect.php");
  global $connect;
  $logo = mysqli_query($connect, "SELECT * FROM logo LIMIT 1") or
  die("could not select logo ". mysqli_error($connect));
  $logoData = mysqli_fetch_assoc($logo);
  $currentPage = basename($_SERVER["PHP_SELF"]);
  ?>
  <div id="sidebar" class="sidebar">
    <div class="sidebar-border mb-3">
      <a class="sidebar-ex" href="../index.php">
        <img width="150px" height="45px" src="pictures/<?= htmlspecialchars($logoData["picture"]) ?>" alt="">
      </a>
    </div>
    <a class="<?= $currentPage === "dashboard.php" ? "active" : "" ?>" href="dashboard.php"><i style="margin-right:10px;" class="fa fa-home"></i> Dashboard</a>
    <a class="<?= $currentPage === "posts.php" ? "active" : "" ?>" href="posts.php"><i style="margin-right:15px;" class="fa fa-clipboard-list"></i>Posts</a>
    <a class="<?= $currentPage === "category.php" ? "active" : "" ?>" href="category.php"><i style="margin-right:15px;" class="fa fa-address-book"></i>Categories</a>
    <a class="<?= $currentPage === "comments.php" ? "active" : "" ?>" href="comments.php"><i style="margin-right:15px;" class="fa fa-comment-dots"></i>Comments</a>
    <a class="<?= $currentPage === "visitors.php" ? "active" : "" ?>" href="visitors.php"><i style="margin-right:15px;" class="fa fa-chart-line"></i>Traffic</a>
    <a class="<?= $currentPage === "media.php" ? "active" : "" ?>" href="media.php"><i style="margin-right:15px;" style="margin-right:10px;" class="fa fa-image"></i>Media gallery</a>
    <a class="<?= $currentPage === "settings.php" ? "active" : "" ?>" href="settings.php"><i style="margin-right:15px;" style="margin-right:10px;" class="fa fa-wrench"></i>settings</a>
    <a class="<?= $currentPage === "profile.php" ? "active" : "" ?>" href="profile.php"><i style="margin-right:15px;" style="margin-right:10px;" class="fa fa-user"></i>Profile</a>
    <form method="post" action="logout.php">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
      <button type="submit" class="sidebar-logout">Log out</button>
    </form>
  </div>


  <!-- Modal -->
  <div class="modal" id="myModal">
    <div class="modal-dialog modal-left text-danger">
      <div class="modal-content modal-sm ">

        <!-- Modal Header -->
        <div class="modal-header moda-head">
          <div class="bella">
            <a class="sidebar-ex" href="../index.php">
              <img width="150px" height="45px" src="pictures/<?= htmlspecialchars($logoData["picture"]) ?>" alt="">
            </a>
          </div>
          <button style="color: orangered;" type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <div class="modal-body moda" style="margin-left: -15%;">

          <ul class="" style="list-style: none;">
            <li class="nav-item ">
              <a class="nav-link <?= $currentPage === "dashboard.php" ? "active" : "" ?>" href="dashboard.php"><i style="margin-right:10px;" class="fa fa-home"></i> Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPage === "posts.php" ? "active" : "" ?>" href="posts.php"><i style="margin-right:15px;" class="fa fa-clipboard-list"></i>Posts</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPage === "category.php" ? "active" : "" ?>" href="category.php"><i style="margin-right:15px;" class="fa fa-address-book"></i>Categories</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPage === "comments.php" ? "active" : "" ?>" href="comments.php"><i style="margin-right:15px;" class="fa fa-comment-dots"></i>Comments</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPage === "visitors.php" ? "active" : "" ?>" href="visitors.php"><i style="margin-right:15px;" class="fa fa-chart-line"></i>Traffic</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPage === "media.php" ? "active" : "" ?>" href="media.php"><i style="margin-right:15px;" class="fa fa-image"></i>Media gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPage === "settings.php" ? "active" : "" ?>" href="settings.php"><i style="margin-right:15px;" class="fa fa-wrench"></i>settings</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $currentPage === "profile.php" ? "active" : "" ?>" href="profile.php"><i style="margin-right:15px;" class="fa fa-user"></i>profile</a>
            </li>
            <li class="nav-item">
              <form method="post" action="logout.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                <button type="submit" class="sidebar-logout">Log out</button>
              </form>
            </li>
          </ul>

        </div>
      </div>
    </div>
  </div>