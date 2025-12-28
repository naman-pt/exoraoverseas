<?php
// ===== AUTH & DB =====
include_once("include/auth.php");
include_once("include/connection.php");

/* ===== UPDATE MESSAGE ===== */
if (isset($_POST['update_message'])) {
    $id      = mysqli_real_escape_string($conn, $_POST['id']);
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $topic   = mysqli_real_escape_string($conn, $_POST['topic']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn, "
        UPDATE contact_messages SET
            name='$name',
            email='$email',
            topic='$topic',
            message='$message'
        WHERE id='$id'
    ");

    header("Location: contact-messages.php?updated=1");
    exit;
}

/* ===== DELETE MESSAGE ===== */
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id='$id'");
    header("Location: contact-messages.php?deleted=1");
    exit;
}

/* ===== FETCH MESSAGES ===== */
$messages = [];
$q = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY submitted_at DESC");
while ($row = mysqli_fetch_assoc($q)) {
    $messages[] = $row;
}

/* ===== DATATABLE SCRIPT ===== */
$script = '<script>new DataTable("#dataTable");</script>';
?>

<?php include './partials/layouts/layoutTop.php'; ?>

<div class="dashboard-main-body">

<!-- SUCCESS / ERROR MESSAGE -->
<?php if (isset($_GET['updated'])) { ?>
<div class="alert alert-success auto-hide-alert">Message updated successfully</div>
<?php } ?>
<?php if (isset($_GET['deleted'])) { ?>
<div class="alert alert-danger auto-hide-alert">Message deleted successfully</div>
<?php } ?>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Orders</h5>
    </div>

    <div class="card-body">
        <table id="dataTable" class="table bordered-table w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th style="text-align: justify;">Topic</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($messages as $i => $m) { ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($m['name']) ?></td>
                    <td><?= htmlspecialchars($m['email']) ?></td>
                    <td><?= htmlspecialchars($m['topic']) ?></td>
                    <td><?= htmlspecialchars($m['message']) ?></td>
                    <td><?= date("d M Y", strtotime($m['submitted_at'])) ?></td>

                    <td class="text-center">
                        <!-- EDIT -->
                        <a href="javascript:void(0)"
                           onclick='editMessage(<?= json_encode($m) ?>)'
                           class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center me-1">
                            <iconify-icon icon="lucide:edit"></iconify-icon>
                        </a>

                        <!-- DELETE -->
                        <a href="?delete=<?= $m['id'] ?>"
                           onclick="return confirm('Delete this message?')"
                           class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                            <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div class="modal fade" id="editModal">
<div class="modal-dialog modal-lg">
<form method="POST" class="modal-content">

<div class="modal-header">
<h5>Edit Message</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" name="id" id="e_id">

<input class="form-control mb-2" name="name" id="e_name" required>
<input class="form-control mb-2" name="email" id="e_email" required>
<input class="form-control mb-2" name="topic" id="e_topic" required>
<textarea class="form-control" name="message" id="e_message" required></textarea>
</div>

<div class="modal-footer">
<button name="update_message" class="btn btn-primary">Update</button>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
</div>

</form>
</div>
</div>

<!-- ================= SCRIPTS ================= -->
<script>
function editMessage(m){
    document.getElementById("e_id").value = m.id;
    document.getElementById("e_name").value = m.name;
    document.getElementById("e_email").value = m.email;
    document.getElementById("e_topic").value = m.topic;
    document.getElementById("e_message").value = m.message;
    new bootstrap.Modal(document.getElementById("editModal")).show();
}

/* Auto hide alerts */
setTimeout(()=>{
    document.querySelectorAll(".auto-hide-alert").forEach(el=>{
        el.style.opacity="0";
        setTimeout(()=>el.remove(),500);
    });
},5000);
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    if (!$.fn.DataTable.isDataTable('#dataTable')) {
        new DataTable('#dataTable', {
            scrollX: true,
            autoWidth: false,
            dom: '<"top"lf>rt<"bottom"ip>'
        });
    }
});
</script>


<?php include './partials/layouts/layoutBottom.php'; ?>
