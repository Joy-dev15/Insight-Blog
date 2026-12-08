<?php

require_once __DIR__ . "/../../includes/security.php";

function require_admin($connect): int
{
    start_app_session();
    $adminId = filter_var($_SESSION["admin_id"] ?? null, FILTER_VALIDATE_INT);
    if ($adminId === false || $adminId === null || $adminId < 1) {
        header("Location: index.php");
        exit;
    }

    $statement = mysqli_prepare($connect, "SELECT id FROM admin WHERE id = ? LIMIT 1");
    if (!$statement) {
        error_log("Could not prepare admin session validation: " . mysqli_error($connect));
        http_response_code(500);
        exit("Admin authentication is unavailable.");
    }
    mysqli_stmt_bind_param($statement, "i", $adminId);
    if (!mysqli_stmt_execute($statement)) {
        error_log("Could not validate admin session: " . mysqli_stmt_error($statement));
        http_response_code(500);
        exit("Admin authentication is unavailable.");
    }

    $result = mysqli_stmt_get_result($statement);
    if (!$result || mysqli_num_rows($result) !== 1) {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php");
        exit;
    }

    return (int) $adminId;
}
