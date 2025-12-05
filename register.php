<?php
include "config/db.php"; 
$success = "";
$error = "";

// =================== ADD TRANSACTION ===================
if (isset($_POST['AddTransaction'])) {
    $tranType = $_POST['transaction_type'];
    $category_id = $_POST['category_id'] ?: NULL;
    $student_id = $_POST['student_id'] ?: NULL;
    $amount = $_POST['amount'];
    $paymentMethod = $_POST['payment_method'];
    $tranDate = $_POST['transaction_date'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO transactions 
        (transaction_type, category_id, student_id, amount, payment_method, transaction_date, description)
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siidsss", $tranType, $category_id, $student_id, $amount, $paymentMethod, $tranDate, $description);

    if ($stmt->execute()) {
        $success = "Transaction added successfully!";
    } else {
        $error = "Insert failed: " . $stmt->error;
    }
    $stmt->close();
}

// =================== UPDATE TRANSACTION ===================
if (isset($_POST['UpdateTransaction'])) {
    $id = $_POST['id'];
    $tranType = $_POST['transaction_type'];
    $category_id = $_POST['category_id'] ?: NULL;
    $student_id = $_POST['student_id'] ?: NULL;
    $amount = $_POST['amount'];
    $paymentMethod = $_POST['payment_method'];
    $tranDate = $_POST['transaction_date'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE transactions 
        SET transaction_type=?, category_id=?, student_id=?, amount=?, payment_method=?, transaction_date=?, description=?
        WHERE id=?");

    $stmt->bind_param("siidsssi", $tranType, $category_id, $student_id, $amount, $paymentMethod, $tranDate, $description, $id);

    if ($stmt->execute()) {
        $success = "Transaction updated successfully!";
    } else {
        $error = "Update failed: " . $stmt->error;
    }
    $stmt->close();
}

// =================== DELETE TRANSACTION ===================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM transactions WHERE id=$id");
    $success = "Transaction deleted successfully!";
    header("Location: index.php?page=transaction");
    exit;
}

// =================== FETCH CATEGORIES & STUDENTS ===================
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
$students = $conn->query("SELECT id, name FROM student ORDER BY name ASC");

// =================== FETCH TRANSACTIONS ===================
$sql = "
    SELECT 
        t.id,
        t.transaction_type,
        c.name AS category_name,
        s.name AS student_name,
        t.amount,
        t.payment_method,
        t.transaction_date,
        t.description,
        t.created_at
    FROM transactions t
    LEFT JOIN categories c ON t.category_id = c.id
    LEFT JOIN student s ON t.student_id = s.id
    ORDER BY t.id ASC
";
$transactions = $conn->query($sql);
?>

<!-- ================= TRANSACTIONS TABLE ================= -->
<div class="card shadow-sm mt-4">
    <div class="card-header bg-info text-white d-flex justify-content-between">
        <h5 class="mb-0">Transactions</h5>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
            <i class="fa-solid fa-plus"></i> Add Transaction
        </button>
    </div>
    <div class="card-body">
        <?php if($success) echo '<div class="alert alert-success">'.$success.'</div>'; ?>
        <?php if($error) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Student</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($transactions->num_rows): ?>
                        <?php while($row = $transactions->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= ucfirst($row['transaction_type']) ?></td>
                                <td><?= $row['category_name'] ?: '-' ?></td>
                                <td><?= $row['student_name'] ?: '-' ?></td>
                                <td><?= number_format($row['amount'], 2) ?></td>
                                <td><?= ucfirst($row['payment_method']) ?></td>
                                <td><?= $row['transaction_date'] ?></td>
                                <td><?= $row['description'] ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <button 
                                        class="btn btn-warning btn-sm editFeeBtn" 
                                       data-id="<?= $row['id'] ?>"
                                       data-transaction_type="<?= $row['transaction_type'] ?>"
                                        data-category="<?= $row['category_name'] ?>"
                                        data-student_name="<?= $row['student_name'] ?>"
                                        data-amount="<?= $row['amount'] ?>"
                                        data-payment_method="<?= $row['payment_method'] ?>"
                                        data-tramsactopm_date="<?= $row['transaction_date'] ?>"
                                        data-description="<?= $row['description'] ?>"
                                        >Edit</button>
                                        
                                    <a href="?delete=<?= $row['id'] ?>" 
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="10" class="text-muted">No transactions found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>



<!-- ================= ADD TRANSACTION MODAL ================= -->
<div class="modal fade" id="addTransactionModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Add Transaction</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="">
                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Transaction Type</label>
                            <select class="form-select" name="transaction_type" required>
                                <option value="">Select Type</option>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student</label>
                            <select class="form-select" name="student_id">
                                <option value="">Select Student</option>
                                <?php foreach ($students as $stu): ?>
                                    <option value="<?= $stu['id'] ?>"><?= $stu['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount</label>
                            <input type="number" class="form-control" name="amount" step="0.01" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select" name="payment_method">
                                <option value="cash">Cash</option>
                                <option value="bank">Bank</option>
                                <option value="online">Online</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Transaction Date</label>
                            <input type="date" class="form-control" name="transaction_date" required>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="2"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-info" name="AddTransaction">Save</button>
                </div>
            </form>

        </div>
    </div>
</div>
<!-- ================= EDIT TRANSACTION MODAL ================= -->
<div class="modal fade" id="editTransactionModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Edit Transaction</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="" id="editTransactionForm>
                <input type="hidden" name="edit_transaction_id" id="edit_transaction_id">

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Transaction Type</label>
                            <select class="form-select" name="transaction_type" id="edit_transaction_type" required>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id" id="edit_category_id">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student</label>
                            <select class="form-select" name="student_id" id="edit_student_id">
                                <option value="">Select Student</option>
                                <?php foreach ($students as $stu): ?>
                                    <option value="<?= $stu['id'] ?>"><?= $stu['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount</label>
                            <input type="number" class="form-control" name="amount" id="edit_amount" step="0.01" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select" name="payment_method" id="edit_payment_method">
                                <option value="cash">Cash</option>
                                <option value="bank">Bank</option>
                                <option value="online">Online</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Transaction Date</label>
                            <input type="date" class="form-control" name="transaction_date" id="edit_transaction_date" required>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="edit_description" rows="2"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning" name="UpdateTransaction">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
   const editButtons = document.querySelectorAll('.editFeeBtn');
const editModal = document.getElementById('editTransactionModal');

editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        editModal.querySelector('#edit_transaction_id').value = btn.getAttribute('data-id');
        editModal.querySelector('#edit_transaction_type').value = btn.getAttribute('data-transaction_type');
        editModal.querySelector('#edit_category_id').value = btn.getAttribute('data-category_id');
        editModal.querySelector('#edit_student_id').value = btn.getAttribute('data-student_id');
        editModal.querySelector('#edit_amount').value = btn.getAttribute('data-amount');
        editModal.querySelector('#edit_payment_method').value = btn.getAttribute('data-payment_method');
        editModal.querySelector('#edit_transaction_date').value = btn.getAttribute('data-transaction_date');
        editModal.querySelector('#edit_description').value = btn.getAttribute('data-description');
        new bootstrap.Modal(editModal).show();
    });
});

</script>

