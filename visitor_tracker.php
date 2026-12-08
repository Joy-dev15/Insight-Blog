<?php
include("admin/db_connect.php");

$page = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH) ?: "/";
$page = substr($page, 0, 191);
$tracker = mysqli_prepare(
    $connect,
    "INSERT INTO visitors (visit_date, page_visited, page_views)
     VALUES (CURDATE(), ?, 1)
     ON DUPLICATE KEY UPDATE page_views = page_views + 1"
);
if (!$tracker) {
    error_log("Could not prepare aggregate page view: " . mysqli_error($connect));
    exit("Page view tracking is unavailable.");
}
mysqli_stmt_bind_param($tracker, "s", $page);
if (!mysqli_stmt_execute($tracker)) {
    error_log("Could not save aggregate page view: " . mysqli_stmt_error($tracker));
    exit("Page view tracking is unavailable.");
}
?>