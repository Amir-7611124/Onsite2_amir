<?php
session_start();
require_once "admin/config/config.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = trim($_POST["user_name"]);
    $userpass = trim($_POST["user_pass"]);

    if (empty($username) || empty($userpass)) {
        $_SESSION["message"] = "Please fill all fields.";
        $_SESSION["message_type"] = "danger";
    } else {
        $hashed_pass = password_hash($_POST["user_pass"], PASSWORD_DEFAULT);
        $stmt_all_u = $conn->prepare("SELECT * FROM `users` WHERE `name` = ?");
        $stmt_all_u->execute([$username]);
        $user = $stmt_all_u->fetch();

        if ($user && password_verify($userpass , $user["password"])) {
            switch ($username) {
                case 'Admin':
                    header("Location:admin/dashboard.php");
                    exit();
                
                default:
                    header("Location:posts_u.php");
                    exit();
            }
            
        } else {
            $_SESSION["message"] = "Invalid Data";
            $_SESSION["message_type"] = "danger";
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
    <title>Log In</title>
</head>

<body class="bg-dark">
    <div class="container vh-100 d-flex flex-column justify-content-center align-items-center">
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
            <h2 class="text-center mb-4"><i class="bi bi-person-circle me-4 text-primary"></i>Log In</h2>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="user_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="user_pass" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-3">Log In</button>
            </form>
            <p class="text-center mt-3">Don't have an account ?? <a href="index.php" class="text-decoration-none">Sign Up</a></p>
        </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>