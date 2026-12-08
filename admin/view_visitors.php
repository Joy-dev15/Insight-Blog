<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/db_connect.php";
require_admin($connect);
header("Location: visitors.php");
exit;