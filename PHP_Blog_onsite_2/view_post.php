<?php
require_once "admin/config/config.php";

if (isset($_GET["view_p_id"])) {

    $view_id = $_GET["view_p_id"];

    $sql = "SELECT * FROM `posts` WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$view_id]);

    $row = $stmt->fetch();

    $conn->prepare("UPDATE `posts` set views = views + 1 WHERE id = ?")->execute([$view_id]);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["user_name"];
    $email = $_POST["user_email"];
    $comment = $_POST["content"];

    if (!empty($name && $email && $comment)) {
        $sql_new_com = "INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)";
        $conn->prepare($sql_new_com)->execute([$view_id, $name, $email, $comment]);
    }
}

$sql_all_com = "SELECT * FROM comments WHERE 
post_id = ? AND status = 'approved' ORDER BY created_at DESC";

$stmt_all_com = $conn->prepare($sql_all_com);
$stmt_all_com->execute([$view_id]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css" />
    <title>BLOG</title>
</head>

<body class="vh-100 d-flex flex-column justify-content-between">
    <header>
        <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
            <a class="navbar-brand ms-5" href="posts_u.php">
                My Blog
            </a>
        </nav>
    </header>

    <div class="container">
        <div class="my-3">
            <h3><?= $row["title"] ?></h3>
            <p class="card-text">
                <small><?= $row["created_at"] ?> | Views: <?= $row["views"] ?></small>
            </p>
            <?php if (!empty($row["image"])): ?>
                <img src="<?= $row["image"] ?>" alt="">
            <?php endif; ?>
            <p class="my-3 card-text"><?= $row["content"] ?></p>
            <a href="posts_u.php" class="btn btn-primary">Back To Posts</a>
        </div>

        <form method="post">
            <div class="row mt-5">
                <p class="fs-2">Comments</p>
                <div class="col-6">
                    <input type="text" placeholder="Your Name" name="user_name" class="form-control">
                </div>
                <div class="col-6">
                    <input type="text" placeholder="Your Email" name="user_email" class="form-control">
                </div>
                <div class="my-3">
                    <textarea name="content" placeholder="Your Comment" class="form-control"></textarea>
                </div>
                <div class="col-3 mb-3">
                    <button type="submit" class="btn btn-primary">Post Comment</button>
                </div>
            </div>
        </form>
        <?php while($row_comment = $stmt_all_com->fetch()):?>
        <div class="border p-3 mb-2">
            <strong><?=$row_comment["name"] ?></strong>
            <small class="text-muted"> - <?=$row_comment["created_at"] ?>
            </small>
            <p class="mb-0"><?=$row_comment["comment"] ?></p>
        </div>
        <?php endwhile;?>
    </div>

    <?php
    require_once "admin/includes/footer.php";
    ?>