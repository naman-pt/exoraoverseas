<?php
include("include/auth.php");
include("include/connection.php");

/* ================= UPDATE ORDER ================= */
if (isset($_POST['update_order'])) {
    $id = (int)$_POST['id'];

    mysqli_query($conn, "
        UPDATE orders SET
            spice       = '".mysqli_real_escape_string($conn,$_POST['spice'])."',
            first_name  = '".mysqli_real_escape_string($conn,$_POST['first_name'])."',
            last_name   = '".mysqli_real_escape_string($conn,$_POST['last_name'])."',
            email       = '".mysqli_real_escape_string($conn,$_POST['email'])."',
            phone       = '".mysqli_real_escape_string($conn,$_POST['phone'])."',
            country     = '".mysqli_real_escape_string($conn,$_POST['country'])."',
            state       = '".mysqli_real_escape_string($conn,$_POST['state'])."',
            city        = '".mysqli_real_escape_string($conn,$_POST['city'])."',
            street      = '".mysqli_real_escape_string($conn,$_POST['street'])."',
            postal_code = '".mysqli_real_escape_string($conn,$_POST['postal_code'])."',
            note        = '".mysqli_real_escape_string($conn,$_POST['note'])."'
        WHERE id='$id'
    ");

     header("Location: orders.php?updated=1");
        exit;
}

/* ================= DELETE ORDER ================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM orders WHERE id='$id'");
    header("Location: orders.php?deleted=1");
    exit;
}

/* ================= FETCH ORDERS ================= */
$orders = [];
$q = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
while ($row = mysqli_fetch_assoc($q)) {
    $orders[] = $row;
}
?>

<?php include './partials/layouts/layoutTop.php'; ?>

<div class="dashboard-main-body">

<?php if (isset($_GET['updated'])): ?>
<div class="alert alert-success" id="msgBox">Order updated successfully</div>
<?php endif; ?>

<?php if (isset($_GET['deleted'])): ?>
<div class="alert alert-danger" id="msgBox">Order deleted successfully</div>
<?php endif; ?>

<script>
setTimeout(()=>{let m=document.getElementById('msgBox');if(m)m.remove();},5000);
</script>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Orders</h5>
    </div>

    <div class="card-body">
        <table id="dataTable" class="table bordered-table w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Spice</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Note</th>
                    <th>Date</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $i => $o): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><span class="badge bg-primary"><?= htmlspecialchars($o['spice']) ?></span></td>
                    <td><?= htmlspecialchars($o['first_name'].' '.$o['last_name']) ?></td>
                    <td><?= htmlspecialchars($o['phone']) ?></td>
                    <td><?= htmlspecialchars($o['email']) ?></td>
                    <td><?= htmlspecialchars($o['street'].' '.$o['city'].' '.$o['state'].' '.$o['country'].' '.$o['postal_code']) ?></td>
                    <td><?= htmlspecialchars($o['note']) ?></td>
                    <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                    <td class="text-center">
                        <a href="javascript:void(0)" onclick='viewOrder(<?= json_encode($o) ?>)' class="w-32-px h-32-px bg-primary-light rounded-circle d-inline-flex align-items-center justify-content-center">
                            <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                        </a>
                        <a href="javascript:void(0)" onclick='editOrder(<?= json_encode($o) ?>)' class="w-32-px h-32-px bg-success-focus rounded-circle d-inline-flex align-items-center justify-content-center">
                            <iconify-icon icon="lucide:edit"></iconify-icon>
                        </a>
                        <a href="?delete=<?= $o['id'] ?>" onclick="return confirm('Delete this order?')" class="w-32-px h-32-px bg-danger-focus rounded-circle d-inline-flex align-items-center justify-content-center">
                            <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<!-- VIEW MODAL -->
<div class="modal fade" id="viewModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Order Details</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="viewBody"></div>
    </div>
  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Order</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="e_id">
        <input class="form-control mb-2" name="spice" id="e_spice" placeholder="Spice">
        <input class="form-control mb-2" name="first_name" id="e_first_name" placeholder="First Name">
        <input class="form-control mb-2" name="last_name" id="e_last_name" placeholder="Last Name">
        <input class="form-control mb-2" name="email" id="e_email" placeholder="Email">
        <input class="form-control mb-2" name="phone" id="e_phone" placeholder="Phone">
        <input class="form-control mb-2" name="country" id="e_country" placeholder="Country">
        <input class="form-control mb-2" name="state" id="e_state" placeholder="State">
        <input class="form-control mb-2" name="city" id="e_city" placeholder="City">
        <input class="form-control mb-2" name="street" id="e_street" placeholder="Street">
        <input class="form-control mb-2" name="postal_code" id="e_postal_code" placeholder="Postal Code">
        <textarea class="form-control" name="note" id="e_note" placeholder="Note"></textarea>
      </div>
      <div class="modal-footer">
        <button name="update_order" class="btn btn-primary">Update</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function viewOrder(o){
  let html='';
  for(let k in o){ html+=`<p><b>${k}</b>: ${o[k]}</p>`; }
  document.getElementById('viewBody').innerHTML=html;
  new bootstrap.Modal(document.getElementById('viewModal')).show();
}

function editOrder(o){
  for(let k in o){ let el=document.getElementById('e_'+k); if(el) el.value=o[k]; }
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    new DataTable('#dataTable', {
        scrollX: true,
        autoWidth: false,
        responsive: false
    });
});
</script>


<?php include './partials/layouts/layoutBottom.php'; ?>
