<?php
include("admin/db_connect.php");
global $connect;
?>

<nav class="navbar navbar-expand-md myheaderbg mb-5">
  <!-- icon to Open Modal -->
  <a href="#" class="icons toggle toggle-margin ml-5" data-toggle="modal" data-target="#myModal"><i class="fa fa-list-ul"></i></a>

  <!-- Links -->
  <?php $indexLogo = mysqli_query($connect, "SELECT * FROM logo") or
    die("could not select logo " . mysqli_error($connect));
  $indexLogo_result = mysqli_fetch_assoc($indexLogo) ?>
  <a class="navbar-brand index-logo" href="index.php"> <img src="admin/pictures/<?= htmlspecialchars($indexLogo_result['picture']) ?>" alt=""></a>

  <!-- Navbar links -->
  <div style="padding: 0 !important;margin: 0;" class="collapse navbar-collapse justify-content-center" id="collapsibleNavbar">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link nav-a" href="news.php">NEWS</a>
      </li>
      <li class="nav-item">
        <a class="nav-link nav-a" href="music.php">MUSIC</a>
      </li>
      <li class="nav-item">
        <a class="nav-link nav-a" href="weddings.php">WEDDINGS</a>
      </li>
      <li class="nav-item">
        <a class="nav-link nav-a" href="style.php">STYLE</a>
      </li>
      <li class="nav-item">
        <a class="nav-link nav-a" href="relationship.php">RELATIONSHIP</a>
      </li>
      </li>
      <li class="nav-item fd-none">
        <a class="nav-link nav-a" href="events.php">EVENTS</a>
      </li>

    </ul>
  </div>
  <div class="icons" style="display: inherit;gap: 1rem;">
    <div id="myOverlay" class="overlay justify-content-center">
      <span class="closebtn" onclick="closeSearch()" title="Close Overlay">×</span>
      <div class="overlay-content">
        <form class="search-form" action="search.php" method="get" role="search">
          <input type="text" placeholder="SEARCH" name="q" aria-label="Search posts" maxlength="100" required>
          <button type="submit" aria-label="Submit search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
        </form>
      </div>
    </div>
    <button style="border: none;background: none;" class="openBtn" onclick="openSearch()"><a class="nav-link nav-i1 " href="#"> <i class="fa-solid fa-magnifying-glass"></i></a></button>
    <a class="nav-link nav-i head-icons" href="#"> <i class="fa-brands fa-facebook-f i-bg-none"></i></a>
    <a class="nav-link nav-i head-icons" href="#"> <i class="fa-brands fa-twitter"></i></a>
    <a class="nav-link nav-i head-icons" href="#"> <i class="fa-brands fa-instagram"></i></a>
    <a class="nav-link nav-i l-icon head-icons" href="#"> <i class="fa-brands fa-youtube"></i></a>
  </div>
</nav>



<!-- Modal -->
<div class="modal " id="myModal">
  <div class="modal-dialog modal-left text-danger">
    <div class="modal-content modal-sm">

      <!-- Modal Header -->
      <div class="modal-header">
        <?php $modLogo = mysqli_query($connect, "SELECT * FROM logo") or
          die("could not select logo " . mysqli_error($connect));
        $result = mysqli_fetch_assoc($modLogo) ?>
        <div class="modal-title"> <img class="logo" src="admin/pictures/<?= htmlspecialchars($result['picture']) ?>" alt=""></div>
        <button type="button" class="close modal-close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body" style="margin-left: -15%;">

        <ul class="" style="list-style: none;">
          <li class="nav-item ">
            <a class="nav-link mod-color" href="news.php">NEWS</a>
          </li>
          <li class="nav-item">
            <a class="nav-link mod-color" href="music.php">MUSIC</a>
          </li>
          <li class="nav-item">
            <a class="nav-link mod-color" href="weddings.php">WEDDING</a>
          </li>
          <li class="nav-item">
            <a class="nav-link mod-color" href="style.php">STYLE</a>
          </li>
          <li class="nav-item">
            <a class="nav-link mod-color" href="relationship.php">RELATIONSHIPS</a>
          </li>
          <li class="nav-item">
            <a class="nav-link mod-color" href="events.php">EVENTS</a>
          </li>

        </ul>

      </div>

      <!-- Modal footer -->
      <div class="modal-footer text-body justify-content-center icons">
        <div class="container">
          <div class="row">
            <div class="col-sm-12 mod-text-align">
              <p class="mod-p" style="font-size: small;">CONNECT WITH US</p>
            </div>
            <div class="col-sm-12 mod-text-align">

              <a class="nav-link mod-dis mod-color head-icons" href="#"> <i style="padding: none;" class="fa-solid fa-magnifying-glass"></i></a>

              <a class="nav-link mod-dis mod-color head-icons" href="#"> <i style="padding: none;" class="fa-brands fa-facebook-f"></i></a>

              <a class="nav-link mod-dis mod-color head-icons" href="#"> <i style="padding: none" class="fa-brands fa-twitter"></i></a>

              <a class="nav-link mod-dis mod-color head-icons" href="#"> <i style="padding: none" class="fa-brands fa-instagram"></i></a>

              <a class="nav-link mod-dis mod-color head-icons" href="#"> <i class="fa-brands fa-youtube"></i></a>

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- 1. jQuery must come first -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- 2. Then Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

<!-- 3. Then Bootstrap 4 JavaScript -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
