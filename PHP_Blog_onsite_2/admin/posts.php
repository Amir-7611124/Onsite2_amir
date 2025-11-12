<?php
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "config/config.php";

$sql = "SELECT posts.*, categories.name AS category_name 
FROM posts
LEFT JOIN categories
ON posts.category_id = categories.id
";
$stmt = $conn->query($sql);

$bg = "success";

if (isset($_GET["del_p_id"])) {
    $id = $_GET["del_p_id"];

    $sql_del_p = "DELETE FROM `posts` Where id = ?";
    $stmt_del_p = $conn->prepare($sql_del_p);
    $stmt_del_p->execute([$id]);

    $_SESSION["message_type"] = "success";
    $_SESSION["message"] = "Deleted Successfuly";

    header("Location:posts.php");
    exit();
}

?>

<main class="col-10 bg-light">
    <div class="d-flex align-items-center justify-content-between">
        <h3 class="border-bottom border-1 py-3" style="padding: 0 10px;"><i class="bi bi-file-text me-2"></i>Post Managment</h3>
        <a href="addpost.php" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Add New Post</a>
    </div>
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
    <div class="content border border-1 my-4 rounded">
        <h5 class="ps-3 py-1">
            All Posts
        </h5>
        <div class="card">
            <div class="card-body">
                <table class="table table-light table-borderless">
                    <thead class="fw-bold">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <?php while ($row = $stmt->fetch()): ?>
                        <?php if (trim(strtolower($row["status"])) == "published") {
                            $bg = "success";
                        ?>
                        <?php } else {
                            $bg = "warning";
                        } ?>
                        <tbody>
                            <tr>
                                <td><?= $row["id"] ?></td>
                                <td><?= $row["title"] ?></td>
                                <td><?= $row["category_name"] ?></td>
                                <td>Admin</td>
                                <td><span class="badge bg-<?= $bg ?> rounded text-white"><?= strtoupper($row["status"]) ?></span></td>

                                <td><?= $row["views"] ?></td>
                                <td><?= $row["created_at"] ?></td>
                                <td>
                                    <a href="editpost.php?edit_p_id=<?= $row["id"] ?>" class="btn btn-primary"><i class="bi bi-pencil me-2"></i>Edit</a>
                                    <a href="posts.php?del_p_id=<?= $row["id"] ?>" class="btn btn-danger"><i class="bi bi-trash3 me-2"></i>Delete</a>
                                </td>
                            </tr>
                        </tbody>
                    <?php endwhile; ?>
                </table>

            </div>
        </div>
    </div>
</main>
<?php
require_once "includes/footer.php";
?>