<?php
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "config/config.php";

$categories = $conn->query("SELECT * FROM categories");



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["post_title"]);
    $content = trim($_POST["post_content"]);
    $status = trim($_POST["post_status"]);
    $category_id = trim($_POST["post_category"]);
    $imageInfo = $_FILES["post_image"];

    $imagefile = "uploads/" . basename($imageInfo["name"]);
    if (getimagesize($imageInfo["tmp_name"]) !== false) {
        if (file_exists("uploads/" . basename($imageInfo["name"]))) {
            $_SESSION["message_type"] = "danger";
            $_SESSION["message"] = "File is already exist, Upload another one Please";
        } else {
            move_uploaded_file($imageInfo["tmp_name"], $imagefile);
        }
    } else {
        $_SESSION["message_type"] = "danger";
        $_SESSION["message"] = "This File isn't an image, Please select a valid image";
    }

    if (empty($_SESSION["message"])) {
        $sql = "INSERT INTO `posts`(`title`, `content`, `category_id` , `image`,`status`) VALUES (? , ? , ? , ? ,? )";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$title, $content, $category_id, $imagefile, $status]);

        $_SESSION["message_type"] = "success";
        $_SESSION["message"] = "Added Successfuly";

        header("Location:posts.php");
        exit();
    }
}
?>

<main class="col-10 bg-light">
    <div class="d-flex align-items-center justify-content-between">
        <h3 class="border-bottom border-1 py-3" style="padding: 0 10px;"><i class="bi bi-file-text me-2"></i>Add New Post</h3>
        <a href="posts.php" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Back To Post</a>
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
        <h5 class="ps-3 py-1"><i class="bi bi-plus-circle me-2"></i>
            Create New Blog Post
        </h5>
        <div class="card">
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <label for="" class="form-label">Post Title</label>
                    <input type="text" name="post_title" class="form-control" required>

                    <label for="" class="form-label mt-2">Content</label>
                    <textarea name="post_content" class="form-control mb-2" required></textarea>

                    <label for="" class="form-label mt-2">Category</label>
                    <select name="post_category" class="form-select mb-2">
                        <?php
                        while ($category = $categories->fetch()):
                            $category_id = $category["id"]; ?>
                            <option value="<?= $category_id ?>"><?= $category["name"] ?></option>
                        <?php endwhile; ?>
                    </select>

                    <label for="" class="form-label mt-2">Status</label>
                    <select name="post_status" class="form-select mb-2">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                    <label for="" class="form-label">Fetured image</label>
                    <input type="file" name="post_image" class="form-control mb-2">

                    <button class="btn btn-primary w-100"><i class="bi bi-plus-circle me-2"></i>Create New Post</button>
                </form>
            </div>
        </div>
    </div>
</main>




<?php
require_once "includes/footer.php";

?>