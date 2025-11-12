<?php
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["cn"])) {
        $name = trim($_POST["cn"]);
        $description = trim($_POST["des"]);

        $sql2 = "INSERT INTO `categories` (`name`, `description`) VALUES (?, ?);";
        $stmt2  = $conn->prepare($sql2);
        $stmt2->execute([$name, $description]);

        $_SESSION["message_type"] = "success";
        $_SESSION["message"] = "Added Successfuly";
    } else if (isset($_POST["update_action"])) {
        $category_name_edit = trim($_POST["cn_edit"]);
        $description_edit = trim($_POST["des_edit"]);

        $id = $_GET["edit_id"];

        $sql_edit = "UPDATE `categories` SET `name`= ? ,`description`= ? WHERE `id` = ?";
        $stmt_edit = $conn->prepare($sql_edit);
        $stmt_edit->execute([$category_name_edit, $description_edit, $id]);


        $_SESSION["message_type"] = "warning";
        $_SESSION["message"] = "Edited Successfuly";
    } else {
        $_SESSION["message_type"] = "danger";
        $_SESSION["message"] = "Category Name is Required";
    }

    header("Location:categories.php");
    exit();
}
$sql = "SELECT * FROM `categories`";

$stmt = $conn->query($sql);

if (isset($_GET["del_id"])) {
    $id = $_GET["del_id"];

    $sql_del = "DELETE FROM `categories` WHERE id = ?";
    $stmt_del = $conn->prepare($sql_del);
    $stmt_del->execute([$id]);


    $_SESSION["message_type"] = "success";
    $_SESSION["message"] = "Deleted Successfuly";

    header("Location:categories.php");
    exit();
}



?>
<main class="col-10 bg-light">
    <div>
        <h3 class="border-bottom border-1 py-3" style="padding: 0 10px;"><i class="bi bi-tags me-2"></i>Categories Managment</h3>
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

    <div class="content border border-1 mb-5 rounded">
        <h5 class="ps-3 py-1">
            Add New Category
        </h5>
        <div class="card">
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-4">
                            <label for="">Category Name <span class="text-danger">*</span></label>
                            <input type="text" name="cn" class="form-control">
                        </div>
                        <div class="col-6">
                            <label for="">Description</label>
                            <input type="text" name="des" class="form-control">
                        </div>
                        <div class="col-2">
                            <label for=""></label>
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle me-2"></i>Add</button>
                        </div>
                    </div>
            </div>
            </form>
        </div>
    </div>
    <div class="content border border-1 my-4 rounded">
        <h5 class="ps-3 py-1">
            All Categories
        </h5>
        <div class="card">
            <div class="card-body">
                <table class="table table-light table-borderless">
                    <thead class="fw-bold">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Created_at</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <?php while ($row = $stmt->fetch()): ?>
                        <tbody>
                            <tr>
                                <td><?= $row["id"] ?></td>
                                <td><?= $row["name"] ?></td>
                                <td><?= $row["description"] ?></td>
                                <td><?= $row["created_at"] ?></td>
                                <td>
                                    <a href="categories.php?edit_id=<?= $row["id"] ?>" class="btn btn-primary"><i class="bi bi-pencil me-2"></i>Edit</a>
                                    <a href="categories.php?del_id=<?= $row["id"] ?>" class="btn btn-danger"><i class="bi bi-trash3 me-2"></i>Delete</a>
                                </td>
                            </tr>
                        </tbody>
                    <?php endwhile ?>
                </table>

            </div>
        </div>
    </div>
    <?php
    $control = "d-block";
    if (isset($_GET["edit_id"])) {
        $id = $_GET["edit_id"];

        $sql3 = "SELECT * FROM `categories` WHERE id = ?";
        $stmt3 = $conn->prepare($sql3);
        $stmt3->execute([$id]); ?>

        <div class="card <?= $control ?>">
            <div class="card-body">
                <form method="post">
                    <?php while ($row_edit = $stmt3->fetch()): ?>
                        <div class="row">
                            <div class="col-4">
                                <label for="">Category Name <span class="text-danger">*</span></label>
                                <input type="text" name="cn_edit" class="form-control" value="<?= $row_edit["name"] ?>">
                            </div>
                            <div class="col-6">
                                <label for="">Description</label>
                                <input type="text" name="des_edit" class="form-control" value="<?= $row_edit["description"] ?>">
                            </div>
                            <div class="col-2">
                                <label for=""></label>
                                <button type="submit" class="btn btn-warning w-100" name="update_action"><i class="bi bi-pencil me-2"></i>Update</button>
                            </div>
                        </div>
                    <?php endwhile; ?>
            </div>
            </form>
        </div>
    <?php
    } else {
        $control = "d-none";
    } ?>
</main>

<?php
require_once "includes/footer.php";

?>