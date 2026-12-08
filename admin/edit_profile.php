<?php
    include("db_connect.php");
    global $connect;

    require_once __DIR__ . "/includes/auth.php";
    $currentAdminId = require_admin($connect);

    $profileStatement = mysqli_prepare($connect, "SELECT username, password FROM admin WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($profileStatement, "i", $currentAdminId);
    mysqli_stmt_execute($profileStatement);
    $profileResult = mysqli_stmt_get_result($profileStatement);
    $adminProfile = mysqli_fetch_assoc($profileResult);
    $currentName = $adminProfile["username"];
    $curPassword = $adminProfile["password"];

    $success = false;
    $errors = [];
    $formData = [
        "name" => "",
    ];
    if (isset($_POST["save"])) {
        verify_csrf_token();
        $name = isset($_POST["name"]) && is_string($_POST["name"]) ? trim($_POST["name"]) : "";
        $currentPassword = isset($_POST["password"]) && is_string($_POST["password"]) ? $_POST["password"] : "";
        $newPassword = isset($_POST["newPassword"]) && is_string($_POST["newPassword"]) ? $_POST["newPassword"] : "";
        $conPassword = isset($_POST["conPassword"]) && is_string($_POST["conPassword"]) ? $_POST["conPassword"] : "";

        $formData = compact("name");

        if (empty($name)) {
            $errors["name"] = "required";
        } elseif (strlen($name) < 3) {
            $errors["name"] = "too short";
        } elseif (strlen($name) > 255) {
            $errors["name"] = "too long";
        }
        
        if(empty($currentPassword)){ $errors["currentPassword"] = "required";
        }elseif(!password_verify($currentPassword, $curPassword)){
            $errors["currentPassword"] = "incorrect";
        }

        if(empty($newPassword)){ $errors["newPassword"] = "required"; }
        elseif(strlen($newPassword) < 12 || strlen($newPassword) > 72) {
            $errors["newPassword"] = "password must be 12 to 72 characters";
        }
        if($newPassword !== $conPassword) {
            $errors["confirmPassword"] = "passwords do not match";
        }

        if (empty($errors)) {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            if ($passwordHash === false) {
                error_log("Could not hash the updated admin password.");
                $errors["newPassword"] = "password could not be saved";
            } else {
                $updateStatement = mysqli_prepare(
                    $connect,
                    "UPDATE admin SET username = ?, password = ? WHERE id = ?"
                );
                if (!$updateStatement) {
                    error_log("Could not prepare admin profile update: " . mysqli_error($connect));
                    $errors["name"] = "profile could not be saved";
                } else {
                    mysqli_stmt_bind_param($updateStatement, "ssi", $name, $passwordHash, $currentAdminId);
                    if (mysqli_stmt_execute($updateStatement)) {
                        header("Location: profile.php");
                        exit;
                    }
                    error_log("Could not update admin profile: " . mysqli_stmt_error($updateStatement));
                    $errors["name"] = "profile could not be saved";
                }
            }
        }
    }
    if(isset($_POST["cancel"])){
        header("location: profile.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("includes/head_links.php"); ?>
</head>

<body style="background-color: white !important;">
    <!-- navbar  -->
    <?php include("includes/sidebar.php"); ?>

    <!-- Page content -->
    <div class="content pt-4">
        <!-- <//?php include("includes/hamburger.php"); ?>
        <span class="nav-page">Profile</span> -->
        <div class="container-fluid profile-display">
            <div class="row container-fluid">

                <!-- <div class="col-sm-12 pt-4" id="profileDetails">
                    <button class="proBotton btn" type="button" onclick="showForm()">
                        <h5>Edit profile details</h5>
                    </button>

                </div> -->

                <div class="col-sm-12 mt-4  formBg" id="profileForm">
                    <form method="post" enctype="multipart/form-data" action="">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(get_csrf_token()) ?>">
                        <h6 class="mb-3">Fill in new admin details</h6>
                        <!-- <//?php if(isset($success)): ?>
                            <p>Update successful</p>
                            <//?php endif; ?> -->
                        <div>
                            <label for="name">New name</label>
                            <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($formData["name"]) ?>">
                            <?php if(isset($errors["name"])): ?>
                                <p class="error-p"><?= htmlspecialchars($errors["name"]) ?></p>
                                <?php endif; ?>
                        </div>
                        <div>
                            <label class="mt-3" for="password">Current password</label>
                            <input type="password" name="password" id="password" class="form-control">
                            <?php if(isset($errors["currentPassword"])): ?>
                                <p class="error-p"><?= htmlspecialchars($errors["currentPassword"]) ?></p>
                                <?php endif; ?>
                        </div>
                        <div>
                            <label class="mt-3" for="newPassword">New password</label>
                            <input type="password" name="newPassword" id="newPassword" class="form-control">
                            <?php if(isset($errors["newPassword"])): ?>
                                <p class="error-p"><?= htmlspecialchars($errors["newPassword"]) ?></p>
                                <?php endif; ?>
                        </div>
                        <div>
                            <label class="mt-3" for="conPassword">confirm new password</label>
                            <input type="password" name="conPassword" id="conPassword" class="form-control">
                            <?php if(isset($errors["confirmPassword"])): ?>
                                <p class="error-p"><?= htmlspecialchars($errors["confirmPassword"]) ?></p>
                                <?php endif; ?>
                        </div>
                        <button class="btn btn-success mt-4" type="submit" name="save" onclick="showForm()">Save</button>
                        <button class="btn btn-danger mt-4" type="sumit" name="cancel" onclick="showDetails()">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- <script src="javascript/script.js"></script> -->
</body>
</html>