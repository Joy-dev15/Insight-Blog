<?php

    include("db_connect.php");
    global $connect;
    require_once __DIR__ . "/../includes/security.php";
    start_app_session();

    $errors = [];

    if (isset($_POST['submit'])) {
        verify_csrf_token();
        $user = isset($_POST["username"]) && is_string($_POST["username"]) ? trim($_POST["username"]) : "";
        $password = isset($_POST["password"]) && is_string($_POST["password"]) ? $_POST["password"] : "";

        $statement = mysqli_prepare($connect, "SELECT id, username, password FROM admin WHERE BINARY username = ? LIMIT 1");
        if (!$statement) {
            error_log("Could not prepare admin login: " . mysqli_error($connect));
            http_response_code(500);
            exit("Login is temporarily unavailable.");
        }
        mysqli_stmt_bind_param($statement, "s", $user);
        if (!mysqli_stmt_execute($statement)) {
            error_log("Could not execute admin login: " . mysqli_stmt_error($statement));
            http_response_code(500);
            exit("Login is temporarily unavailable.");
        }

        $result = mysqli_stmt_get_result($statement);
        $admin = $result ? mysqli_fetch_assoc($result) : null;
        if ($admin && password_verify($password, $admin["password"])) {
            session_regenerate_id(true);
            $_SESSION["admin_id"] = (int) $admin["id"];
            unset($_SESSION["csrf_token"]);
            header("Location: dashboard.php");
            exit;
        } else {
            $errors["login"] = "Invalid username or password.";
        }
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>
     <?php include("includes/head_links.php");?>
    <link rel="stylesheet" href="../style.css">
    
</head>

<body>
    <div class="container c-style mt-5 p-5">
        <div class="row ">
            <div class="col-lg-12 ">
                <p class="text-danger">
                </p>
                <form action="" method="post">
                    <div class="form-group">
                        <label for="">Username</label>
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                        <input type="text" id="username" name="username" class="form-control"
                        value="<?php if(isset($user)){ echo htmlspecialchars($user); }?>">
                    </div>
                    <div class="form-group">
                        <label for="">Password</label>
                        <input type="password" id="password" name="password" class="form-control">
                        <?php if(isset($errors["login"])):?>
                            <p class="error-p"><?= htmlspecialchars($errors["login"]) ?></p>
                        <?php endif;?>
                    </div>
                    <input type="submit" name="submit" id="submit" class="btn btn-danger">
                </form>
            </div>
        </div>
    </div>
</body>

</html>