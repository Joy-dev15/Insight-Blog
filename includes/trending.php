<div>
    <div class="drending-v">
        <h6 class="drending-v-h61">TRENDS</h6>
    </div>

    <?php
    global $connect;
    $trending_select = mysqli_query($connect, "SELECT * FROM news WHERE cat_id= 'trending' 
             ORDER BY id DESC LIMIT 5") or die("could not select new " . mysqli_error($connect));
    while ($row = mysqli_fetch_assoc($trending_select)): ?>
        <a href="view_post.php?id=<?= (int) $row['id'] ?>" class="vid-a">
            <div class="trending-content mb-3">
                <img class="sidebar-trend-image" src="admin/pictures/<?= htmlspecialchars($row['picture']) ?>" alt="">
                <p class="trending-con-p"><?= htmlspecialchars($row['title']) ?></p>
            </div>
        </a>
    <?php endwhile; ?>

</div>