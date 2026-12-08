<?php

$configPath = __DIR__ . "/db_config.php";
if (!is_file($configPath)) {
    http_response_code(500);
    exit("Database config is missing. Copy db_config.example.php to db_config.php and configure it.");
}

$dbConfig = require $configPath;
$connect = mysqli_connect(
    $dbConfig["host"],
    $dbConfig["username"],
    $dbConfig["password"],
    $dbConfig["database"]
);
if (!$connect) {
    error_log("Database connection failed: " . mysqli_connect_error());
    http_response_code(500);
    exit("Database connection failed. Check the local database configuration.");
}

if (!mysqli_set_charset($connect, "utf8mb4")) {
    error_log("Could not set the database connection charset: " . mysqli_error($connect));
    http_response_code(500);
    exit("Database connection setup failed.");
}
?>