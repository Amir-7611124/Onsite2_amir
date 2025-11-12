<?php
require_once "admin/config/config.php";


$sql = "SELECT * FROM `posts` WHERE status = 'published'";

$stmt = $conn->query($sql);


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
        <p class="fs-2">Latest Posts</p>
        <?php while($row = $stmt->fetch()):?>
        <div class="card mb-3">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="<?=$row["image"]?>" class="img-fluid rounded-start" alt="Card title" />
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title"><?=$row["title"]?></h5>
                        <p class="card-text">
                            <small class="text-muted"><?=$row["created_at"]?></small>
                        </p>
                        <p class="card-text">
                            <?=$row["content"]?>
                        </p>
                        <a href="view_post.php?view_p_id=<?=$row["id"]?>" class="btn btn-outline-primary">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile;?>
    </div>

    <?php
    require_once "admin/includes/footer.php";
    ?>