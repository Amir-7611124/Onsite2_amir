<?php
require_once "includes/header.php";
require_once "includes/sidebar.php";
require_once "config/config.php";

$sql = "SELECT * FROM `comments`";
$stmt = $conn->query($sql);


if (isset($_GET["approve_p_id"])) {
    $id = $_GET["approve_p_id"];
    $newStatus = "approved";

    $sql_a = "UPDATE `comments` SET `status` = ? WHERE id = ?";
    $stmt_a = $conn->prepare($sql_a);
    $stmt_a->execute([$newStatus, $id]);

    $_SESSION["message"] = "Approved Successfuly";
    $_SESSION["message_type"] = "success";

    header("Location:comments.php");
    exit();

} else if (isset($_GET["rej_p_id"])) {
    $id = $_GET["rej_p_id"];
    $newStatus = "rejected";

    $sql_r = "UPDATE `comments` SET `status` = ? WHERE id = ?";
    $stmt_r = $conn->prepare($sql_r);
    $stmt_r->execute([$newStatus, $id]);

    $_SESSION["message"] = "Rejected Successfuly";
    $_SESSION["message_type"] = "success";

    header("Location:comments.php");
    exit();
    
} else if (isset($_GET["del_p_id"])) {
    $id = $_GET["del_p_id"];

    $sql_d = "DELETE FROM `comments` WHERE id = ?";
    $stmt_d = $conn->prepare($sql_d);
    $stmt_d->execute([$id]);

    $_SESSION["message"] = "Deleted Successfuly";
    $_SESSION["message_type"] = "success";

    header("Location:comments.php");
    exit();
}



?>

<main class="col-10 bg-light">
    <div class="d-flex align-items-center justify-content-between">
        <h3 class="border-bottom border-1 py-3" style="padding: 0 10px;"><i class="bi bi-chat-dots me-2"></i>Comments Managment</h3>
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
            All Comments
        </h5>
        <div class="card">
            <div class="card-body">
                <table class="table table-light table-borderless">
                    <thead class="fw-bold">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Comment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <?php while ($row = $stmt->fetch()): ?>
                        <?php switch ($row["status"]) {
                            case 'pending':
                                $bg = "warning";
                                break;

                            case 'approved':
                                $bg = "success";
                                break;

                            case 'rejected':
                                $bg = "danger";
                                break;
                        } ?>
                        <tbody>
                            <tr>
                                <td><?= $row["id"] ?></td>
                                <td><?= $row["name"] ?></td>
                                <td><?= $row["comment"] ?></td>
                                <td><span class="badge bg-<?= $bg ?> rounded text-white"><?= strtoupper($row["status"]) ?></span></td>
                                <td><?= $row["created_at"] ?></td>
                                <td>
                                    <a href="comments.php?approve_p_id=<?= $row["id"] ?>" class="btn btn-success"><i class="bi bi-check me-2"></i>Approve</a>
                                    <a href="comments.php?rej_p_id=<?= $row["id"] ?>" class="btn btn-danger"><i class="bi bi-x me-2"></i>Reject</a>
                                    <a href="comments.php?del_p_id=<?= $row["id"] ?>" class="btn btn-danger"><i class="bi bi-trash3 me-2"></i>Delete</a>
                                </td>
                            </tr>
                        </tbody>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>
    </div>
    <?php
    $sql_count_all = "SELECT COUNT(*) AS total_comments FROM comments";
    $stmt_count_all = $conn->query($sql_count_all);
    $row_count_all = $stmt_count_all->fetch();

    $sql_count_p = "SELECT COUNT(*) AS total_pending FROM comments WHERE status = 'pending'";
    $stmt_count_p = $conn->query($sql_count_p);
    $row_count_p = $stmt_count_p->fetch();

    $sql_count_a = "SELECT COUNT(*) AS total_approved FROM comments WHERE status = 'approved'";
    $stmt_count_a = $conn->query($sql_count_a);
    $row_count_a = $stmt_count_a->fetch();

    $sql_count_r = "SELECT COUNT(*) AS total_rejected FROM comments WHERE status = 'rejected'";
    $stmt_count_r = $conn->query($sql_count_r);
    $row_count_r = $stmt_count_r->fetch();
    ?>
    <div class="row text-white my-5 fs-4">

        <div class="col-3">
            <div class="card-body  bg-primary rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p><?= $row_count_all["total_comments"] ?></p>
                        <p>Total Comments</p>
                    </div>
                    <i class="bi bi-chat-dots"></i>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card-body  bg-warning rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p><?= $row_count_p["total_pending"] ?></p>
                        <p>Pending</p>
                    </div>
                    <i class="bi bi-clock"></i>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card-body  bg-success rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p><?= $row_count_a["total_approved"] ?></p>
                        <p>Approved</p>
                    </div>
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="card-body  bg-danger rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p><?= $row_count_r["total_rejected"] ?></p>
                        <p>Rejected</p>
                    </div>
                    <i class="bi bi-x-circle me-2"></i>
                </div>
            </div>
        </div>
    </div>
</main>



<?php
require_once "includes/footer.php";
?>