<?php
session_start();
require_once "admin/config/config.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = trim($_POST["user_name"]);
    $userpass = trim($_POST["user_pass"]);

    if (empty($username) || empty($userpass)) {
        $_SESSION["message"] = "Please fill all fields.";
        $_SESSION["message_type"] = "danger";

    } elseif (strlen($userpass) < 6) {
        $_SESSION["message"] = "Password must be at least 6 characters!";
        $_SESSION["message_type"] = "danger";

    } else {
        $stmt_all_u = $conn->prepare("SELECT * FROM `users` WHERE `name` = ?");
        $stmt_all_u->execute([$username]);
        $user = $stmt_all_u->fetch();

        if ($user) {
            $_SESSION["message"] = "You Already Have an acount, Log In Directly";
            $_SESSION["message_type"] = "info";

            header("Location:login.php");
            exit();
        } else {
            $hashed_pass = password_hash($_POST["user_pass"], PASSWORD_DEFAULT);
            $sql_add_u = "INSERT INTO `users` (`name`, `password`) VALUES (?, ?)";
            $stmt_add_u = $conn->prepare($sql_add_u);
            $stmt_add_u->execute([$username, $hashed_pass]);

            $_SESSION["message"] = "Register Done Successfuly, Log In To Continue";
            $_SESSION["message_type"] = "success";

            header("Location:login.php");
            exit();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css" />
    <title>Register</title>
</head>

<body class="bg-dark">
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <?php if (isset($_SESSION["message"])): ?>
            <div class="alert alert-<?= $_SESSION["message_type"] ?> alert-dismissible">
                <?= $_SESSION["message"] ?>
                <button type='button' class='btn-close' data-bs-dismiss='alert'>
                </button>
            </div>
        <?php
            unset($_SESSION["message"]);
            unset($_SESSION["message_type"]);
        endif; ?>
        <div class="card p-5 bg-light">
            <h2 class="text-center mb-4"><i class="bi bi-person-circle me-4 text-primary"></i>Register Now</h2>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="user_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="user_pass" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-3">Create Account</button>
            </form>
            <p class="text-center mt-3">Already have an account ?? <a href="login.php" class="text-decoration-none">Sign In</a></p>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>