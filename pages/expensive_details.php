<?php
include "config/db.php"; 
$success = "";
$error = "";

// =================== ADD EXPENSE ===================
if (isset($_POST['AddExpense'])) {
    $transaction_id = $_POST['transaction_id'];
    $vendor = $_POST['vendor'];
    $bill_number = $_POST['bill_number'];
    $expense_date = $_POST['expense_date'];

    $stmt = $conn->prepare("INSERT INTO expense_details (transaction_id, vendor, bill_number, expense_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $transaction_id, $vendor, $bill_number, $expense_date);

    if ($stmt->execute()) {
        $success = "Expense added successfully.";
    } else {
        $error = "Error: " . $stmt->error;
    }
}
// =================== UPDATE EXPENSE ===================
if (isset($_POST['UpdateExpense'])) {
    $id = $_POST['edit_id'];
    $transaction_id = $_POST['edit_transaction_id'];
    $vendor = $_POST['edit_vendor'];
    $bill_number = $_POST['edit_bill_number'];
    $expense_date = $_POST['edit_expense_date'];

    $stmt = $conn->prepare("
        UPDATE expense_details 
        SET transaction_id=?, vendor=?, bill_number=?, expense_date=?
        WHERE id=?
    ");
    $stmt->bind_param("isssi", $transaction_id, $vendor, $bill_number, $expense_date, $id);

    if ($stmt->execute()) {
        $success = "Expense updated successfully.";
    } else {
        $error = "Error updating: " . $stmt->error;
    }
}
// =================== DELETE ===================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM expense_details WHERE id=$id");
    $success = "Expense deleted successfully.";
}
// =================== FETCH TRANSACTIONS ===================
$transactions = $conn->query("SELECT * FROM transactions ORDER BY id DESC");
// =================== FETCH EXPENSES ===================
$expenses = $conn->query("
    SELECT e.*, t.amount, t.transaction_type
    FROM expense_details e
    LEFT JOIN transactions t ON e.transaction_id = t.id
    ORDER BY e.id ASC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Expense Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">

    <h2 class="mb-3">Expense Details </h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <!-- =================== ADD EXPENSE FORM =================== -->
    <div class="card mb-4 ">
        <div class="card-header bg-primary text-white">Add Expense</div>
        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Transaction</label>
                    <select name="transaction_id" class="form-control" required>
                        <option value="">Select Transaction</option>
                        <?php foreach ($transactions as $t) { ?>
                            <option value="<?= $t['id']; ?>">
                                <?= "#".$t['id']." | ".$t['transaction_type']." | Rs ".$t['amount']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vendor</label>
                    <input type="text" name="vendor" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bill Number</label>
                    <input type="text" name="bill_number" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Expense Date</label>
                    <input type="date" name="expense_date" class="form-control" required>
                </div>

                <button type="submit" name="AddExpense" class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>
    <!--  EXPENSES TABLE  -->
    <div class="card">
        <div class="card-header bg-dark text-white">All Expenses</div>
        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Transaction</th>
                        <th>Vendor</th>
                        <th>Bill No</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($e = $expenses->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $e['id']; ?></td>
                        <td>#<?= $e['transaction_id']; ?></td>
                        <td><?= $e['vendor']; ?></td>
                        <td><?= $e['bill_number']; ?></td>
                        <td><?= $e['expense_date']; ?></td>
                        <td><?= $e['amount']; ?></td>
                        <td><?= $e['transaction_type']; ?></td>

                        <td>
                            <button 
                                class="btn btn-warning btn-sm editBtn"
                                data-id="<?= $e['id']; ?>"
                                data-transaction="<?= $e['transaction_id']; ?>"
                                data-vendor="<?= $e['vendor']; ?>"
                                data-bill="<?= $e['bill_number']; ?>"
                                data-date="<?= $e['expense_date']; ?>"
                            >Edit</button>

                            <a href="?delete=<?= $e['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this expense?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

<!--  EDIT MODAL-->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST">

        <div class="modal-header bg-warning">
            <h5 class="modal-title">Edit Expense</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <input type="hidden" name="edit_id" id="edit_id">

            <div class="mb-3">
                <label class="form-label">Transaction</label>
                <select name="edit_transaction_id" id="edit_transaction_id" class="form-control">
                    <?php
                    $trans = $conn->query("SELECT * FROM transactions ORDER BY id DESC");
                    foreach ($trans as $tr) {
                        echo "<option value='{$tr['id']}'>#{$tr['id']} | {$tr['transaction_type']} | Rs {$tr['amount']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Vendor</label>
                <input type="text" name="edit_vendor" id="edit_vendor" class="form-control">
            </div>

            <div class="mb-3">
                <label>Bill Number</label>
                <input type="text" name="edit_bill_number" id="edit_bill_number" class="form-control">
            </div>

            <div class="mb-3">
                <label>Expense Date</label>
                <input type="date" name="edit_expense_date" id="edit_expense_date" class="form-control">
            </div>

        </div>

        <div class="modal-footer">
            <button type="submit" name="UpdateExpense" class="btn btn-warning">Update</button>
        </div>

      </form>

    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Fill Modal With Data
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', () => {

        document.getElementById('edit_id').value = btn.dataset.id;
        document.getElementById('edit_transaction_id').value = btn.dataset.transaction;
        document.getElementById('edit_vendor').value = btn.dataset.vendor;
        document.getElementById('edit_bill_number').value = btn.dataset.bill;
        document.getElementById('edit_expense_date').value = btn.dataset.date;

        new bootstrap.Modal(document.getElementById('editModal')).show();
    });
});
</script>

</body>
</html>
