<?php

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/db_connect.php";

fwrite(STDOUT, "Admin username: ");
$username = trim((string) fgets(STDIN));
fwrite(STDOUT, "Admin password (minimum 12 characters): ");
$password = rtrim((string) fgets(STDIN), "\r\n");
fwrite(STDOUT, "Confirm password: ");
$confirmation = rtrim((string) fgets(STDIN), "\r\n");

if ($username === "" || strlen($username) > 255) {
    fwrite(STDERR, "Username must contain 1 to 255 characters.\n");
    exit(1);
}
if (strlen($password) < 12 || strlen($password) > 72) {
    fwrite(STDERR, "Password must contain 12 to 72 bytes.\n");
    exit(1);
}
if ($password !== $confirmation) {
    fwrite(STDERR, "Passwords do not match.\n");
    exit(1);
}

$select = mysqli_prepare($connect, "SELECT id FROM admin WHERE BINARY username = ? LIMIT 1");
if (!$select) {
    error_log("Could not prepare admin lookup: " . mysqli_error($connect));
    fwrite(STDERR, "Could not look up admin account.\n");
    exit(1);
}
mysqli_stmt_bind_param($select, "s", $username);
if (!mysqli_stmt_execute($select)) {
    error_log("Could not look up admin account: " . mysqli_stmt_error($select));
    fwrite(STDERR, "Could not look up admin account.\n");
    exit(1);
}
$result = mysqli_stmt_get_result($select);
$existing = $result ? mysqli_fetch_assoc($result) : null;
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
if ($passwordHash === false) {
    fwrite(STDERR, "Could not hash the password.\n");
    exit(1);
}

if ($existing) {
    $statement = mysqli_prepare($connect, "UPDATE admin SET password = ? WHERE id = ?");
    if (!$statement) {
        error_log("Could not prepare admin credential update: " . mysqli_error($connect));
        fwrite(STDERR, "Could not prepare admin credential update.\n");
        exit(1);
    }
    $adminId = (int) $existing["id"];
    mysqli_stmt_bind_param($statement, "si", $passwordHash, $adminId);
} else {
    $statement = mysqli_prepare($connect, "INSERT INTO admin (username, password) VALUES (?, ?)");
    if (!$statement) {
        error_log("Could not prepare admin credential insert: " . mysqli_error($connect));
        fwrite(STDERR, "Could not prepare admin credential insert.\n");
        exit(1);
    }
    mysqli_stmt_bind_param($statement, "ss", $username, $passwordHash);
}

if (!mysqli_stmt_execute($statement)) {
    error_log("Could not save admin credentials: " . mysqli_stmt_error($statement));
    fwrite(STDERR, "Could not save admin credentials.\n");
    exit(1);
}

fwrite(STDOUT, "Admin credentials saved.\n");
