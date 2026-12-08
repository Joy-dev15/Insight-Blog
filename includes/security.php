<?php

function start_app_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            "lifetime" => 0,
            "path" => "/",
            "secure" => $isHttps,
            "httponly" => true,
            "samesite" => "Lax",
        ]);
    } else {
        session_set_cookie_params(0, "/", "", $isHttps, true);
    }
    session_start();
}

function get_csrf_token(): string
{
    start_app_session();
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function verify_csrf_token(): void
{
    start_app_session();
    $submittedToken = $_POST["csrf_token"] ?? null;
    if (
        !is_string($submittedToken) ||
        empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $submittedToken)
    ) {
        http_response_code(403);
        exit("Invalid request token.");
    }
}
