<?php
require_once __DIR__ . "/../includes/security.php";
start_app_session();
verify_csrf_token();

$_SESSION = [];
$cookieParams = session_get_cookie_params();
if (PHP_VERSION_ID >= 70300) {
    setcookie(session_name(), "", [
        "expires" => time() - 42000,
        "path" => $cookieParams["path"],
        "domain" => $cookieParams["domain"],
        "secure" => $cookieParams["secure"],
        "httponly" => $cookieParams["httponly"],
        "samesite" => "Lax",
    ]);
} else {
    setcookie(
        session_name(),
        "",
        time() - 42000,
        $cookieParams["path"],
        $cookieParams["domain"],
        $cookieParams["secure"],
        $cookieParams["httponly"]
    );
}
session_destroy();

header("Location: index.php");
exit;
