<?php
include "config/db.php";

$success = "";
$error = "";
//  ADD FEE STRUCTURE 
if (isset($_POST['AddFees'])) {
    $RoomType = $_POST['room_type'];
    $MonthlyFees = $_POST['monthly_fee'];
    $SecurityDeposit = $_POST['security_deposit'];
    $EffTFrom = $_POST['effective_from'];

    $stmt = $conn->prepare("INSERT INTO fee_structure (room_type, monthly_fee, security_deposit, effective_from) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdds", $RoomType, $MonthlyFees, $SecurityDeposit, $EffTFrom);

    if ($stmt->execute()) {
        $success = "Fees Structure added successfully!";
    } else {
        $error = "Insert failed: " . $stmt->error;
    }
    $stmt->close();
}

//  UPDATE FEE STRUCTURE 
if (isset($_POST['UpdateFeeStructure'])) {
    $id = $_POST['id'];
    $RoomType = $_POST['room_type'];
    $MonthlyFees = $_POST['monthly_fee'];
    $SecurityDeposit = $_POST['security_deposit'];
    $EffTFrom = $_POST['effective_from'];

    $stmt = $conn->prepare("UPDATE fee_structure SET room_type=?, monthly_fee=?, security_deposit=?, effective_from=? WHERE id=?");
    $stmt->bind_param("sddsi", $RoomType, $MonthlyFees, $SecurityDeposit, $EffTFrom, $id);

    if ($stmt->execute()) {
        $success = "Fees Structure updated successfully!";
    } else {
        $error = "Update failed: " . $stmt->error;
    }
    $stmt->close();
}

//  DELETE FEE STRUCTURE
if (isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM fee_structure WHERE id=?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
}

// FETCH ALL
$FeeStructure = $conn->query("SELECT * FROM fee_structure ORDER BY id ASC");
?>

<!-- MESSAGES -->
<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>
<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>
<!--  FEE STRUCTURE LIST-->
<div class="card shadow-sm">
    <div class="card-header bg-warning text-white d-flex justify-content-between">
        <h5 class="mb-0">Fee Structure</h5>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addFeeStructureModal">
            <i class="fa-solid fa-plus"></i> Add Fee Structure
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Room Type</th>
                        <th>Monthly Fee</th>
                        <th>Security Deposit</th>
                        <th>Effective From</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($FeeStructure->num_rows > 0): ?>
                    <?php while ($row = $FeeStructure->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['room_type'] ?></td>
                        <td><?= $row['monthly_fee'] ?></td>
                        <td><?= $row['security_deposit'] ?></td>
                        <td><?= $row['effective_from'] ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <!-- Edit Button -->
                            <button class="btn btn-warning btn-sm editFeeBtn" data-id="<?= $row['id'] ?>"
                                data-room_type="<?= $row['room_type'] ?>" data-monthly_fee="<?= $row['monthly_fee'] ?>"
                                data-security_deposit="<?= $row['security_deposit'] ?>"
                                data-effective_from="<?= $row['effective_from'] ?>">
                                <i class="fa-solid fa-pen"></i> Edit
                            </button>

                            <!-- Delete Form -->
                            <form method="POST" style="display:inline;"
                                onsubmit="return confirm('Are you sure to delete this fee structure?');">
                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-muted">No Fee Structure found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!--  ADD FEE STRUCTURE MODAL  -->
<div class="modal fade" id="addFeeStructureModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Add Fee Structure</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Room Type</label>
                            <select class="form-select" name="room_type" required>
                                <option value="">Select Type</option>
                                <option value="single">Single</option>
                                <option value="shared">Shared</option>
                                <option value="luxury">Luxury</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Monthly Fee</label>
                            <input type="number" class="form-control" name="monthly_fee" step="0.01" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Security Deposit</label>
                            <input type="number" class="form-control" name="security_deposit" step="0.01" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Effective From</label>
                            <input type="date" class="form-control" name="effective_from" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="AddFees" class="btn btn-warning">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--  EDIT FEE STRUCTURE MODAL  -->
<div class="modal fade" id="editFeeStructureModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title text-white">Edit Fee Structure</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Room Type</label>
                            <select class="form-select" name="room_type" required>
                                <option value="single">Single</option>
                                <option value="shared">Shared</option>
                                <option value="luxury">Luxury</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Monthly Fee</label>
                            <input type="number" class="form-control" name="monthly_fee" step="0.01" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Security Deposit</label>
                            <input type="number" class="form-control" name="security_deposit" step="0.01" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Effective From</label>
                            <input type="date" class="form-control" name="effective_from" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="UpdateFeeStructure" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--  EDIT BUTTON JS  -->
<script>
const editButtons = document.querySelectorAll('.editFeeBtn');
const editModal = document.getElementById('editFeeStructureModal');

editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        editModal.querySelector('input[name="id"]').value = btn.getAttribute('data-id');
        editModal.querySelector('select[name="room_type"]').value = btn.getAttribute('data-room_type');
        editModal.querySelector('input[name="monthly_fee"]').value = btn.getAttribute(
            'data-monthly_fee');
        editModal.querySelector('input[name="security_deposit"]').value = btn.getAttribute(
            'data-security_deposit');
        editModal.querySelector('input[name="effective_from"]').value = btn.getAttribute(
            'data-effective_from');

        new bootstrap.Modal(editModal).show();
    });
});
</script>