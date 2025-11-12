<?php
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "config/config.php";

$sql_u = "SELECT * FROM `users` WHERE `name` != 'Admin' ";
$stmt = $conn->query($sql_u);

if (isset($_GET["user_d_a"])) {
    $user_id = $_GET["user_d_a"];

    $sql_d_u = "DELETE FROM `users` WHERE id = ?";
    $stmt_d_u = $conn->prepare($sql_d_u);
    $stmt_d_u->execute([$user_id]);

    $_SESSION["message"] = "User Deleted Successfuly By Admin";
    $_SESSION["message_type"] = "success";

    header("Location:users.php");
    exit();
}

?>
<main class="col-10 bg-light">
    <?php if (isset($_SESSION["message"])): ?>
        <div class="alert alert-<?= $_SESSION["message_type"] ?> alert-dismissible mt-4">
            <?= $_SESSION["message"] ?>
            <button type='button' class='btn-close' data-bs-dismiss='alert'>
            </button>
        </div>
    <?php
        unset($_SESSION["message"]);
        unset($_SESSION["message_type"]);
    endif; ?>
    <h1 class="my-5">Users</h1>
    <div class="card">
        <div class="card-body">
            <table class="table table-light table-borderless">
                <thead class="fw-bold">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <?php while ($row = $stmt->fetch()): ?>
                    <tbody>
                        <tr>
                            <td><?= $row["id"] ?></td>
                            <td><?= $row["name"] ?></td>
                            <td>
                                <a href="users.php?user_d_a=<?= $row["id"] ?>" class="btn btn-danger">Remove Account</a>
                            </td>
                        </tr>
                    </tbody>
                <?php endwhile ?>
            </table>

        </div>
    </div>
</main>

<?php
require_once "includes/footer.php";
?>