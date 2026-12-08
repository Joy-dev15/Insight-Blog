<?php

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

$configPath = __DIR__ . "/db_config.php";
if (!is_file($configPath)) {
    fwrite(STDERR, "Database config is missing. Copy db_config.example.php to db_config.php first.\n");
    exit(1);
}
$dbConfig = require $configPath;
$connect = mysqli_connect($dbConfig["host"], $dbConfig["username"], $dbConfig["password"]);
if (!$connect) {
    error_log("Database server connection failed: " . mysqli_connect_error());
    fwrite(STDERR, "Could not connect to the database server.\n");
    exit(1);
}

$databaseName = $dbConfig["database"];
if (!preg_match('/^[A-Za-z0-9_]+$/', $databaseName)) {
    fwrite(STDERR, "Invalid database name in db_config.php.\n");
    exit(1);
}

if (!mysqli_query($connect, "CREATE DATABASE IF NOT EXISTS `" . $databaseName . "` CHARACTER SET utf8mb4")) {
    error_log("Could not create database: " . mysqli_error($connect));
    fwrite(STDERR, "Could not create the configured database.\n");
    exit(1);
}

fwrite(STDOUT, "Database created or already exists.\n");
?>